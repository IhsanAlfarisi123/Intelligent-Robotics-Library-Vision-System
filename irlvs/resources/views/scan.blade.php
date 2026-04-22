<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold">
            🎥 Scan Buku (Webcam)
        </h2>
    </x-slot>

    <div class="p-6 max-w-3xl mx-auto text-center">

        <!-- Scanner -->
        <div id="reader" class="w-full border rounded-lg overflow-hidden"></div>

        <!-- Result -->
        <div id="result" class="mt-4 text-lg font-semibold text-gray-700">
            Arahkan kamera ke barcode ISBN
        </div>

        <!-- Action -->
        <button id="btnScan"
            class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg shadow">
             Scan Lagi
        </button>

    </div>

    <!-- Beep Sound -->
    <audio id="beep" src="https://actions.google.com/sounds/v1/cartoon/wood_plank_flicks.ogg"></audio>

    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        let html5QrCode;
        let isScanning = false;
        let currentCameraId = null;

        const resultEl = document.getElementById('result');
        const beep = document.getElementById('beep');
        const btnScan = document.getElementById('btnScan');

        //  START SCANNER
        function startScanner() {

            resultEl.innerText = "📷 Scanner aktif...";
            isScanning = false;

            html5QrCode = new Html5Qrcode("reader");

            Html5Qrcode.getCameras().then(devices => {

                if (devices && devices.length) {

                    currentCameraId = devices[0].id;

                    html5QrCode.start(
                        currentCameraId,
                        {
                            fps: 5, // lebih stabil
                            qrbox: { width: 250, height: 150 }
                        },
                        onScanSuccess
                    );

                } else {
                    resultEl.innerText = "❌ Kamera tidak ditemukan";
                }
            }).catch(err => {
                resultEl.innerText = "❌ Error kamera: " + err;
            });
        }

        //  STOP SCANNER
        function stopScanner() {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    console.log("Scanner stopped");
                }).catch(err => console.error(err));
            }
        }

        //  SUCCESS SCAN
        function onScanSuccess(decodedText) {

            if (isScanning) return;
            isScanning = true;

            const isbn = decodedText.trim();

            //  Beep
            beep.play();

            resultEl.innerText = "⏳ Memproses ISBN: " + isbn;

            fetch('/api/scan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    isbn: isbn
                })
            })
            .then(res => res.json())
            .then(data => {

                let title = data.data?.title ?? 'Tidak ditemukan';
                let status = data.status ?? 'unknown';

                resultEl.innerHTML = `
                    📚 <b>${title}</b><br>
                    <span class="text-sm text-gray-500">
                        ISBN: ${isbn} | Status: ${status}
                    </span>
                `;

                // 🔥 STOP setelah sukses (biar gak spam)
                stopScanner();

            })
            .catch(err => {

                console.error(err);

                resultEl.innerHTML = `
                    ❌ Error koneksi
                `;

                stopScanner();
            });
        }

        //  BUTTON SCAN ULANG
        btnScan.addEventListener('click', () => {
            stopScanner();
            setTimeout(() => {
                startScanner();
            }, 500);
        });

        //  AUTO START
        startScanner();

    </script>

</x-app-layout>