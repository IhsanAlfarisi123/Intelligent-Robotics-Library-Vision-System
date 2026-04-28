<x-app-layout>

    <!-- HEADER -->
    <x-slot name="header">
    <div class="flex items-center justify-between bg-black/60 backdrop-blur-xl border border-cyan-400/20 px-6 py-4 rounded-xl shadow-[0_0_20px_rgba(0,255,255,0.2)]">
        
        <div class="flex items-center gap-4">
            <!-- BUTTON TOGGLE -->
          <button onclick="toggleSidebar()" 
                class="text-cyan-400 text-2xl">
                ☰
            </button>

            <h2 class="font-semibold text-xl text-cyan-400 tracking-wide">
                📊 Intelligent Robotics Library Vision System Monitoring Dashboard
            </h2>
        </div>

        <div class="text-white text-sm">
            {{ Auth::user()->name }}
        </div>
    </div>
</x-slot>

    <div class="flex min-h-screen bg-[#020617] text-cyan-300 relative">

        <!-- SIDEBAR -->
      <aside id="sidebar" 
class="fixed z-50 w-64 h-full bg-black/70 backdrop-blur-xl 
border-r border-cyan-400/20 text-cyan-300 p-6 
transform -translate-x-full transition-transform duration-300">
            <h2 class="text-lg font-bold mb-8">IRLVS</h2>

            <nav class="space-y-2 text-sm">
                <button onclick="showSection('dashboard')" class="w-full text-left px-4 py-2 rounded-lg bg-indigo-600">
                    📊 Dashboard
                </button>

                <button onclick="showSection('books')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-slate-800">
                    📚 Data Buku
                </button>

                <button onclick="showSection('logs')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-slate-800">
                    📡 Scan Logs
                </button>

                <button onclick="showSection('scan')" class="w-full text-left px-4 py-2 rounded-lg hover:bg-slate-800">
                    🎥 Scan Buku
                </button>
            </nav>
        </aside>
        
        <div id="overlay" 
            class="fixed inset-0 bg-black/50 hidden z-40 md:hidden"
            onclick="toggleSidebar()">
        </div>

        <!-- MAIN -->
        <main class="flex-1 p-6 md:ml-64">
            <div class="max-w-7xl mx-auto">

                <!-- DASHBOARD -->
                <div id="dashboard_section">
                    <p class="text-slate-500 text-sm mb-6">
                        Intelligent Robotic Library Vision System Dashboard
                    </p>

                    <div class="grid md:grid-cols-4 gap-6 mb-10">
                        <div class="p-6 rounded-2xl text-white bg-gradient-to-r from-blue-500 to-indigo-600 shadow-lg">
                            <p>Total Scans</p>
                            <h2 id="total_scans" class="text-3xl font-bold mt-2">0</h2>
                        </div>

                       <div class="p-6 rounded-2xl text-white bg-gradient-to-r from-emerald-500 to-green-600 shadow-lg">
                            <p>Books Found</p>
                            <h2 id="total_found" class="text-3xl font-bold mt-2">0</h2>
                        </div>

                        <div class="p-6 rounded-2xl text-white bg-gradient-to-r from-red-500 to-pink-600 shadow-lg">
                            <p>Not Found</p>
                            <h2 id="total_not_found" class="text-3xl font-bold mt-2">0</h2>
                        </div>

                        <div class="p-6 rounded-2xl text-white bg-gradient-to-r from-yellow-400 via-amber-500 to-yellow-600 shadow-lg">
                            <p>Today</p>
                            <h2 id="today_scans" class="text-3xl font-bold mt-2">0</h2>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow p-6 mb-10">
                        <h2 class="text-lg font-semibold mb-4 text-blue-900">📈 Scan Activity</h2>
                        <canvas id="dailyChart"></canvas>
                    </div>

                    <div class="bg-white rounded-2xl shadow p-6 mb-10">
                        <h2 class="text-lg font-semibold mb-4 text-blue-900">📚 Recent Scans</h2>
                        <div id="recent_list" class="divide-y text-sm"></div>
                    </div>
                </div>

                <!-- BOOKS -->
                <div id="books_section" class="hidden">
    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-blue-900">📚 Data Buku</h2>

            <!-- ACTION BUTTONS -->
            <div class="space-x-2">
                <a href="{{ route('print.report') }}" 
   class="px-3 py-1 bg-gray-800 text-white rounded inline-block">
    🖨️ Print
    </a>

                <a href="/api/scan/export/pdf" class="px-3 py-1 bg-red-500 text-white rounded">
    PDF
</a>

<a href="/api/scan/export/excel" class="px-3 py-1 bg-green-500 text-white rounded">
    Excel
</a>

<a href="/api/scan/export/csv" class="px-3 py-1 bg-blue-500 text-white rounded">
    CSV
</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border" id="booksTable">
                <thead>
                <tr class="bg-slate-100 text-gray-600">
                    <th class="p-2">No</th>
                    <th class="p-2">ISBN</th>
                    <th class="p-2">Judul</th>
                    <th class="p-2">Source</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Confidence</th>
                    <th class="p-2">Waktu Scan</th>
                </tr>
            </thead>
        <tbody id="books_table" class="text-black"></tbody>
    </table>
</div>

          

        <!-- PAGINATION -->
        <div class="flex justify-between mt-4">
            <button onclick="changePage(-1)" class="px-3 py-1 bg-slate-700 text-white rounded">
                ⬅ Prev
            </button>

            <span id="page_info" class="text-sm text-gray-600"></span>

            <button onclick="changePage(1)" class="px-3 py-1 bg-slate-700 text-white rounded">
                Next ➡
            </button>
        </div>

    </div>
</div>

                <!-- LOGS -->
                <div id="logs_section" class="hidden">
                    <div class="bg-white rounded-2xl shadow p-6">
                        <h2 class="text-lg font-semibold text-blue-900">📡 Scan Logs</h2>
                        <div id="logs_list"></div>
                    </div>
                </div>

                <!-- SCAN -->
                <div id="scan_section" class="hidden">
                    <div class="bg-white rounded-2xl shadow p-6 max-w-xl">
                         <h2 class="text-lg font-semibold text-blue-900">🎥 Scan Buku</h2>

                        <div id="reader"></div>
                        <div id="scan_result" class="mt-4 text-sm"></div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- LIB -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    

    <script>
        let chart;
        let html5QrCode;
        let lastScan = '';

        function showSection(section) {
            ['dashboard','books','logs','scan'].forEach(s=>{
                document.getElementById(s+'_section').classList.add('hidden');
            });

            document.getElementById(section+'_section').classList.remove('hidden');

            if(section==='books') loadBooks();
            if(section==='logs') loadLogs();
            if(section==='scan') startScanner();
        }

        // SCANNER
        function startScanner(){
            if(html5QrCode) return;

            html5QrCode = new Html5Qrcode("reader");

            Html5Qrcode.getCameras().then(devices=>{
                if(devices.length){
                    html5QrCode.start(
                        devices[0].id,
                        { fps:10, qrbox:250 },
                        onScanSuccess
                    );
                }
            });
        }

        function onScanSuccess(decodedText){
            if(decodedText===lastScan) return;
            lastScan = decodedText;

            document.getElementById('scan_result').innerText = "⏳ Processing...";

            fetch('/api/scan',{
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'Accept':'application/json',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}'
                },
                body:JSON.stringify({ isbn:decodedText })
            })
            .then(res=>res.json())
            .then(data=>{
                new Audio('https://www.soundjay.com/buttons/sounds/beep-07.mp3').play();

                document.getElementById('scan_result').innerHTML =
                    `📚 ${data.data?.title ?? 'Not Found'} <br> Status: ${data.status}`;

                loadStats();
                loadRecent();
            })
            .catch(()=>{
                document.getElementById('scan_result').innerText = '❌ Error';
            });

            setTimeout(()=>lastScan='',3000);
        }

        // ================== DATA ==================

        // STATS
        async function loadStats(){
            try {
                let res = await fetch('/api/scan/stats');
                let d = await res.json();

                total_scans.innerText = d.total_scans ?? 0;
                total_found.innerText = d.total_found ?? 0;
                total_not_found.innerText = d.total_not_found ?? 0;
                today_scans.innerText = d.today_scans ?? 0;

            } catch (err) {
                console.error('Stats error:', err);
            }
        }


        // RECENT SCAN
        async function loadRecent(){
            try {
                let res = await fetch('/api/scan/recent');
                let data = await res.json();

                recent_list.innerHTML = '';

                if(!data.length){
                    recent_list.innerHTML = `<div class="text-gray-400">Belum ada scan</div>`;
                    return;
                }

                data.forEach(i=>{
                    recent_list.innerHTML += `
                    <div class="py-2 flex justify-between items-center">
                        <div class="text-gray-600">${i.isbn}</div>
                        <div class="font-medium text-blue-900">${i.title ?? 'Not Found'}</div>
                    </div>`;
                });

            } catch (err) {
                console.error('Recent error:', err);
            }
        }


        // BOOKS (FULL TABLE)
        async function loadBooks(){
            try {
                let res = await fetch('/api/scan/books');
                let data = await res.json();

                books_table.innerHTML = '';

                if(!data.length){
                    books_table.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center text-gray-400 p-4">
                                Tidak ada data buku
                            </td>
                        </tr>`;
                    return;
                }

                data.forEach((i, index)=>{
                    books_table.innerHTML += `
                    <tr class="border-b hover:bg-slate-50">
                        <td class="p-2">${index + 1}</td>

                        <td class="p-2 text-gray-600">
                            ${i.isbn ?? '-'}
                        </td>

                        <td class="p-2 font-medium">
                            ${i.title ?? 'Tidak ditemukan'}
                        </td>

                        <td class="p-2">
                            ${i.source ?? '-'}
                        </td>

                        <td class="p-2">
                            <span class="px-2 py-1 rounded text-white text-xs 
                            ${i.status === 'found' ? 'bg-green-500' : 'bg-red-500'}">
                                ${i.status ?? '-'}
                            </span>
                        </td>

                        <td class="p-2 text-center">
                            ${i.confidence ?? 0}
                        </td>

                        <td class="p-2 text-xs text-gray-500">
                            ${i.created_at 
                                ? new Date(i.created_at).toLocaleString() 
                                : '-'}
                        </td>
                    </tr>
                    `;
                });

            } catch (err) {
                console.error('Books error:', err);
            }
        }


        // LOGS (LEBIH RAPI)
        async function loadLogs(){
            try {
                let res = await fetch('/api/scan/recent');
                let data = await res.json();

                logs_list.innerHTML = '';

                if(!data.length){
                    logs_list.innerHTML = `<div class="text-gray-400">Tidak ada log</div>`;
                    return;
                }

                data.forEach(i=>{
                    logs_list.innerHTML += `
                    <div class="flex justify-between border-b py-2 text-sm">
                        <span class="text-black">${i.isbn}</span>

                        <span class="font-semibold 
                            ${i.status === 'found' ? 'text-green-600' : 'text-red-600'}">
                            ${i.status}
                        </span>
                    </div>`;
                });

            } catch (err) {
                console.error('Logs error:', err);
            }
        }


        // CHART
        async function loadChart(){
            try {
                let res = await fetch('/api/scan/daily');
                let data = await res.json();

                let labels = data.map(d=>d.date);
                let totals = data.map(d=>d.total);

                if(chart) chart.destroy();
            chart = new Chart(dailyChart,{
            type:'line',
            data:{
                labels,
                datasets:[{
                    label: 'Scan per Hari',
                    data: totals,

                    borderColor: '#06b6d4',
                    backgroundColor: 'rgba(6,182,212,0.2)',

                    fill: true,
                    tension: 0.4,

                    pointBackgroundColor: '#22d3ee',
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options:{
                plugins:{
                    legend:{
                        labels:{
                            color:'#334155'
                        }
                    }
                },
                scales:{
                    x:{
                        ticks:{ color:'#64748b' },
                        grid:{ color:'rgba(0,0,0,0.05)' }
                    },
                    y:{
                        ticks:{ color:'#64748b' },
                        grid:{ color:'rgba(0,0,0,0.05)' }
                    }
                }
            }
});



                
            } catch (err) {
                console.error('Chart error:', err);
            }
        }


        // ================== INIT ==================

        loadStats();
        loadRecent();
        loadChart();

        // auto refresh
        setInterval(()=>{
            loadStats();
            loadRecent();
        }, 5000);

        function showSection(section) {
            ['dashboard','books','logs','scan'].forEach(s=>{
                document.getElementById(s+'_section').classList.add('hidden');
            });

            document.getElementById(section+'_section').classList.remove('hidden');

            // AUTO CLOSE SIDEBAR (MOBILE)
            if(window.innerWidth < 768){
                toggleSidebar();
            }

            if(section==='books') loadBooks();
            if(section==='logs') loadLogs();
            if(section==='scan') startScanner();
        }

        function toggleSidebar(){
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    sidebar.classList.toggle('-translate-x-full');

    // overlay hanya untuk mobile
    if(window.innerWidth < 768){
        overlay.classList.toggle('hidden');
    }
}
        window.addEventListener('load', () => {
            if (window.innerWidth >= 768) {
                document.getElementById('sidebar').classList.remove('-translate-x-full');
            }
        });
    </script>
</x-app-layout>