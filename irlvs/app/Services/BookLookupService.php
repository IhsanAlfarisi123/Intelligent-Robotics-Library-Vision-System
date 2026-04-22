<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BookLookupService
{
    /* ================= CONFIG AI ================= */
    private $sourceWeight = [
        'SLiMS' => 5,
        'Google' => 4,
        'OpenLibrary' => 4,
        'ISBNdb' => 5,
        'OneSearch' => 2,
        'cache' => 3
    ];

    /* ================= MAIN FUNCTION ================= */
    public function find($isbn)
    {
        $isbn = $this->sanitizeIsbn($isbn);

        if (!$this->isValidIsbn($isbn)) {
            return $this->notFound();
        }

        return Cache::remember("book_lookup_$isbn", now()->addMinutes(30), function () use ($isbn) {

            $candidates = [];

            if ($book = $this->findFromSlims($isbn)) $candidates[] = $book;
            if ($book = $this->findFromCacheDb($isbn)) $candidates[] = $book;
            if ($book = $this->fromGoogle($isbn)) $candidates[] = $book;
            if ($book = $this->fromOpenLibrary($isbn)) $candidates[] = $book;
            if ($book = $this->fromIsbnDb($isbn)) $candidates[] = $book;
            if ($book = $this->fromOneSearch($isbn)) $candidates[] = $book;

            if (empty($candidates)) {
                return $this->notFound();
            }

            //  AI lokal (cepat)
            $best = $this->pickBest($candidates);

            //  SMART MERGE
            $merged = $this->smartMerge($candidates);
            $best = array_merge($best, array_filter($merged));

            //  GEMINI FALLBACK (hanya jika confidence rendah)
            if (($best['confidence'] ?? 'low') === 'low') {
                $ai = $this->askGemini($candidates);

                if ($ai && !empty($ai['title'])) {
                    $best = array_merge($best, $ai);
                    $best['source'] = 'Gemini';
                    $best['confidence'] = 'high';
                }
            }

            //  SAVE CACHE DB
            $this->storeExternalCache($isbn, $best);

            return $best;
        });
    }

    /* ================= AI CORE ================= */

    private function pickBest($data)
    {
        foreach ($data as $i => &$item) {

            $score = 0;

            // Kelengkapan data
            if (!empty($item['title']) && $item['title'] !== 'Tidak ditemukan') $score += 5;
            if (!empty($item['authors']) && $item['authors'] !== '-') $score += 3;
            if (!empty($item['publisher']) && $item['publisher'] !== '-') $score += 2;
            if (!empty($item['published_year']) && $item['published_year'] !== '-') $score += 1;

            // Bobot sumber
            $score += $this->sourceWeight[$item['source']] ?? 1;

            // Voting similarity
            foreach ($data as $j => $other) {
                if ($i === $j) continue;

                $score += $this->similarity(
                    $item['title'],
                    $other['title']
                ) / 20;
            }

            // Penalti
            if ($item['title'] === 'Tidak ditemukan') {
                $score -= 5;
            }

            $item['score'] = $score;
        }

        usort($data, fn($a, $b) => $b['score'] <=> $a['score']);

        $best = $data[0];

        // Confidence
        $best['confidence'] = $this->confidence($best, $data);

        return $best;
    }

    private function similarity($a, $b)
    {
        if (!$a || !$b) return 0;

        $a = $this->normalize($a);
        $b = $this->normalize($b);

        similar_text($a, $b, $percent);

        return $percent;
    }

    private function normalize($text)
    {
        return strtolower(preg_replace('/[^a-z0-9]/', '', $text));
    }

    private function confidence($best, $data)
    {
        $match = 0;

        foreach ($data as $item) {
            if ($this->similarity($best['title'], $item['title']) > 70) {
                $match++;
            }
        }

        if ($match >= 3) return 'high';
        if ($match == 2) return 'medium';
        return 'low';
    }

    private function smartMerge($data)
    {
        $result = [
            'title' => null,
            'authors' => null,
            'publisher' => null,
            'published_year' => null,
        ];

        foreach ($data as $item) {

            if (!$result['title'] && !empty($item['title'])) {
                $result['title'] = $item['title'];
            }

            if (!$result['authors'] && $item['authors'] !== '-') {
                $result['authors'] = $item['authors'];
            }

            if (!$result['publisher'] && $item['publisher'] !== '-') {
                $result['publisher'] = $item['publisher'];
            }

            if (!$result['published_year'] && $item['published_year'] !== '-') {
                $result['published_year'] = $item['published_year'];
            }
        }

        return $result;
    }

    /* ================= GEMINI AI ================= */

    private function askGemini($data)
    {
        try {
            $apiKey = env('GEMINI_API_KEY');
            if (!$apiKey) return null;

            $prompt = "Pilih data buku paling akurat dari JSON ini dan kembalikan hanya JSON dengan field: title, authors, publisher, published_year:\n"
                . json_encode($data);

            $res = Http::timeout(10)->post(
                "https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent?key=$apiKey",
                [
                    "contents" => [
                        [
                            "parts" => [
                                ["text" => $prompt]
                            ]
                        ]
                    ]
                ]
            );

            if (!$res->successful()) return null;

            $text = $res->json()['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$text) return null;

            //  ambil JSON dari response
            preg_match('/\{.*\}/s', $text, $match);
            if (!isset($match[0])) return null;

            $json = json_decode($match[0], true);

            if (!$json) return null;

            return [
                'title' => $json['title'] ?? null,
                'authors' => is_array($json['authors'] ?? null)
                    ? implode(', ', $json['authors'])
                    : ($json['authors'] ?? '-'),
                'publisher' => $json['publisher'] ?? '-',
                'published_year' => $json['published_year'] ?? '-',
            ];

        } catch (\Throwable $e) {
            Log::error('Gemini Error: '.$e->getMessage());
            return null;
        }
    }

    /* ================= DATA SOURCES ================= */

    private function findFromSlims($isbn)
    {
        try {
            $book = DB::connection('slims')
                ->table('biblio')
                ->whereRaw("REPLACE(REPLACE(isbn_issn,'-',''),' ','') LIKE ?", ["%$isbn%"])
                ->first();

            if (!$book) return null;

            return $this->format([
                'title' => $book->title ?? null,
                'authors' => [$book->author ?? '-'],
                'publisher' => $book->publisher ?? null,
                'published_year' => $book->publish_year ?? null,
                'source' => 'SLiMS'
            ]);

        } catch (\Throwable $e) {
            Log::error('SLiMS Error: '.$e->getMessage());
            return null;
        }
    }

    private function fromGoogle($isbn)
    {
        try {
            $res = Http::timeout(6)->get(
                'https://www.googleapis.com/books/v1/volumes',
                ['q' => "isbn:$isbn"]
            );

            if (!$res->successful()) return null;

            $v = $res->json()['items'][0]['volumeInfo'] ?? null;
            if (!$v) return null;

            return $this->format([
                'title' => $v['title'] ?? null,
                'authors' => $v['authors'] ?? [],
                'publisher' => $v['publisher'] ?? null,
                'published_year' => $this->year($v['publishedDate'] ?? null),
                'source' => 'Google'
            ]);

        } catch (\Throwable $e) {
            return null;
        }
    }

    private function fromOpenLibrary($isbn)
    {
        try {
            $res = Http::timeout(6)->get(
                'https://openlibrary.org/api/books',
                [
                    'bibkeys' => "ISBN:$isbn",
                    'format' => 'json',
                    'jscmd' => 'data'
                ]
            );

            $book = $res->json()["ISBN:$isbn"] ?? null;
            if (!$book) return null;

            return $this->format([
                'title' => $book['title'] ?? null,
                'authors' => collect($book['authors'] ?? [])->pluck('name')->toArray(),
                'publisher' => $book['publishers'][0]['name'] ?? null,
                'published_year' => $this->year($book['publish_date'] ?? null),
                'source' => 'OpenLibrary'
            ]);

        } catch (\Throwable $e) {
            return null;
        }
    }

    private function fromIsbnDb($isbn)
    {
        if (!config('services.isbndb.key')) return null;

        try {
            $res = Http::withHeaders([
                'Authorization' => config('services.isbndb.key')
            ])->timeout(6)->get("https://api2.isbndb.com/book/$isbn");

            $b = $res->json()['book'] ?? null;
            if (!$b) return null;

            return $this->format([
                'title' => $b['title'] ?? null,
                'authors' => $b['authors'] ?? [],
                'publisher' => $b['publisher'] ?? null,
                'published_year' => $this->year($b['date_published'] ?? null),
                'source' => 'ISBNdb'
            ]);

        } catch (\Throwable $e) {
            return null;
        }
    }

    private function fromOneSearch($isbn)
    {
        try {
            $html = Http::timeout(6)
                ->get('https://onesearch.id/Search/Results', ['lookfor' => $isbn])
                ->body();

            if (preg_match('/class="title".*?<a.*?>(.*?)<\/a>/s', $html, $m)) {
                return $this->format([
                    'title' => trim(strip_tags($m[1])),
                    'source' => 'OneSearch'
                ]);
            }

        } catch (\Throwable $e) {}

        return null;
    }

    private function findFromCacheDb($isbn)
    {
        $row = DB::table('external_books')
            ->where('isbn', $isbn)
            ->where('updated_at', '>=', now()->subDays(7))
            ->first();

        if (!$row) return null;

        return $this->format([
            'title' => $row->title,
            'authors' => $row->authors ? explode(', ', $row->authors) : [],
            'publisher' => $row->publisher,
            'published_year' => $row->published_year,
            'source' => 'cache'
        ]);
    }

    /* ================= UTIL ================= */

    private function format($d)
    {
        return [
            'status' => !empty($d['title']) ? 'found' : 'not_found',
            'title' => $d['title'] ?? 'Tidak ditemukan',
            'authors' => is_array($d['authors'] ?? null)
                ? implode(', ', $d['authors'])
                : ($d['authors'] ?? '-'),
            'publisher' => $d['publisher'] ?? '-',
            'published_year' => $d['published_year'] ?? '-',
            'source' => $d['source'] ?? '-'
        ];
    }

    private function sanitizeIsbn($isbn)
    {
        return strtoupper(preg_replace('/[^0-9X]/', '', $isbn));
    }

    private function isValidIsbn($isbn)
    {
        return strlen($isbn) === 10 || strlen($isbn) === 13;
    }

    private function year($date)
    {
        return $date ? substr($date, 0, 4) : null;
    }

    private function notFound()
    {
        return [
            'status' => 'not_found',
            'title' => 'Buku tidak ditemukan',
            'authors' => '-',
            'publisher' => '-',
            'published_year' => '-',
            'source' => 'none',
            'confidence' => 'low'
        ];
    }

    private function storeExternalCache($isbn, $data)
    {
        DB::table('external_books')->updateOrInsert(
            ['isbn' => $isbn],
            [
                'title' => $data['title'],
                'authors' => $data['authors'],
                'publisher' => $data['publisher'],
                'published_year' => $data['published_year'],
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}