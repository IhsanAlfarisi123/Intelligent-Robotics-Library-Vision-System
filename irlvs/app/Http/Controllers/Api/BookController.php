<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookController extends Controller
{
    public function index(Request $request)
    {
        try {

            $query = DB::table('biblio')
                ->select(
                    'biblio_id',
                    'title',
                    'isbn_issn',
                    'publish_year',
                    'classification',
                    'image'
                );

            //  SEARCH (judul / isbn)
            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('isbn_issn', 'like', '%' . $request->search . '%');
                });
            }

            //  LIMIT (default 50, max 100 biar aman)
            $limit = min($request->limit ?? 50, 100);

            $books = $query->limit($limit)->get();

            return response()->json([
                'success' => true,
                'total' => $books->count(),
                'data' => $books
            ]);

        } catch (\Throwable $e) {

            Log::error('BOOK ERROR', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data buku'
            ], 500);
        }
    }
}