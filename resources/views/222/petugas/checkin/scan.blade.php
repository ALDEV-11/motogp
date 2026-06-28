<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Check-in Tiket - Petugas</title>
    <link rel="icon" href="{{ asset('dist-landing/images/MotoGp.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
    <script src="{{ asset('dist-dashboard/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/js/config.js') }}"></script>
    <style>
        #camera {
            background: #000;
            position: relative;
            display: block;
            width: 100%;
            height: 400px;
            border: 2px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }

        #camera video,
        #camera canvas {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover;
            display: block;
        }

        .result-card {
            animation: slideIn 0.3s ease-in;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        @include('222.petugas.partials.sidebar')

        <div class="layout-page">
            <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached bg-navbar-light" data-bs-theme="light">
                <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                    <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                        <i class="bx bx-menu bx-sm"></i>
                    </a>
                </div>
                <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                    <ul class="navbar-nav flex-row align-items-center ms-auto">
                        <!-- User -->
                        <li class="nav-item navbar-dropdown dropdown-user dropdown">
                            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                <div class="avatar avatar-online">
                                    <span class="avatar-initial rounded-circle bg-label-warning">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</span>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar avatar-online">
                                                    <span class="avatar-initial rounded-circle bg-label-warning">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</span>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <span class="fw-semibold d-block">{{ session('user_name') }}</span>
                                                <small class="text-muted">Petugas</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li><div class="dropdown-divider"></div></li>
                                <li>
                                    <form method="POST" action="{{ route('auth.logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bx bx-power-off me-2"></i>
                                            <span class="align-middle">Log Out</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        <!--/ User -->
                    </ul>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <h4 class="mb-4">Check-in Tiket (Scanner)</h4>

    <div class="row">
        <!-- Camera Scanner Section -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Scanner Barcode Kamera</h5>
                </div>
                <div class="card-body">
                    <div id="camera"></div>
                    <div class="mt-3">
                        <button type="button" class="btn btn-primary" id="startBtn" onclick="startCamera()">
                            <i class="bx bx-camera"></i> Mulai Scanner
                        </button>
                        <button type="button" class="btn btn-danger" id="stopBtn" onclick="stopCamera()" style="display: none;">
                            <i class="bx bx-stop-circle"></i> Hentikan Scanner
                        </button>
                        <button type="button" class="btn btn-warning" id="resetBtn" onclick="resetResult()">
                            <i class="bx bx-refresh"></i> Reset
                        </button>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">Arahkan barcode ke kamera untuk scan otomatis</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Statistik Check-in</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Total Tiket:</span>
                            <h6 class="mb-0" id="totalTiket">-</h6>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Sudah Check-in:</span>
                            <h6 class="mb-0 text-success" id="sudahCheckin">-</h6>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Belum Check-in:</span>
                            <h6 class="mb-0 text-warning" id="belumCheckin">-</h6>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary w-100 mt-2" onclick="loadStatistics()">
                        <i class="bx bx-refresh"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scan Result Section -->
    <div class="row">
        <div class="col-12">
            <div id="resultContainer" style="display: none;">
                <div class="card result-card" id="resultCard">
                    <div class="card-body">
                        <div id="resultContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('dist-dashboard/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('dist-dashboard/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('dist-dashboard/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('dist-dashboard/assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('dist-dashboard/assets/js/main.js') }}"></script>
<!-- Include QuaggaJS from CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>

<script>
    let cameraActive = false;
    let lastScannedCode = null;
    let scanTimeout = null;
    let scanDelay = 1000; // Delay antara scan (ms)
    let isSubmittingBarcode = false;
    let detectorAttached = false;

    // Inisialisasi statistik saat page load
    document.addEventListener('DOMContentLoaded', function() {
        loadStatistics();
    });

    // Start Camera
    function startCamera() {
        const cameraTarget = document.querySelector('#camera');
        const startBtn = document.getElementById('startBtn');
        const stopBtn = document.getElementById('stopBtn');
        
        console.log("Starting camera...");
        
        // Disable tombol start
        startBtn.disabled = true;
        startBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Loading...';
        
        // Reset nilai sebelum memulai
        lastScannedCode = null;
        
        if (!cameraTarget) {
            startBtn.disabled = false;
            startBtn.innerHTML = '<i class="bx bx-camera"></i> Mulai Scanner';
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Elemen kamera tidak ditemukan.',
                confirmButtonColor: '#0d6efd'
            });
            return;
        }

        // Pastikan stream lama sudah mati
        stopCamera(true);

        // Bersihkan container sebelum init ulang
        cameraTarget.innerHTML = '';
        
        // Tunggu sebentar sebelum init ulang
        setTimeout(() => {
            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: cameraTarget,
                    constraints: {
                        width: { ideal: 1280 },
                        height: { ideal: 720 },
                        facingMode: { ideal: "environment" }
                    }
                },
                locator: {
                    halfSample: true,
                    patchSize: "medium",
                },
                numOfWorkers: 4,
                frequency: 20,
                locate: true,
                decoder: {
                    multiple: false,
                    readers: ["code_128_reader"]
                }
            }, function(err) {
                if (err) {
                    console.error("Quagga init error:", err);
                    
                    startBtn.disabled = false;
                    startBtn.innerHTML = '<i class="bx bx-camera"></i> Mulai Scanner';
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error Kamera',
                        html: err.name === 'NotAllowedError' 
                            ? '<p>Akses kamera ditolak. Silakan izinkan akses kamera di browser.</p><p style="font-size: 12px; color: #999;">Error: ' + err.message + '</p>'
                            : '<p>Gagal mengakses kamera.</p><p style="font-size: 12px; color: #999;">Error: ' + err.message + '</p>',
                        confirmButtonColor: '#0d6efd'
                    });
                    return;
                }
                
                console.log("Quagga initialized successfully");
                
                // Setup event listener sebelum start
                if (!detectorAttached) {
                    Quagga.onDetected(onBarcodeDetected);
                    detectorAttached = true;
                }
                
                // Start camera
                Quagga.start();
                cameraActive = true;
                
                // Update UI
                startBtn.style.display = 'none';
                stopBtn.style.display = 'inline-block';
                stopBtn.disabled = false;
                
                console.log("Camera active and ready to scan");
            });
        }, 100);
    }

    // Callback untuk barcode detection
    function onBarcodeDetected(result) {
        const code = result.codeResult.code;
        
        console.log("Barcode detected:", code);
        
        // Hindari duplikat scan dalam jangka waktu singkat
        if (lastScannedCode === code && scanTimeout) {
            return;
        }
        
        lastScannedCode = code;
        clearTimeout(scanTimeout);
        
        // Submit barcode
        submitBarcode(code);
        
        // Set timeout sebelum allow scan berikutnya
        scanTimeout = setTimeout(() => {
            lastScannedCode = null;
        }, scanDelay);
    }

    // Stop Camera
    function stopCamera(silent = false) {
        const startBtn = document.getElementById('startBtn');
        const stopBtn = document.getElementById('stopBtn');

        if (!silent && stopBtn) {
            stopBtn.disabled = true;
            stopBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Stopping...';
        }
        
        try {
            if (detectorAttached) {
                Quagga.offDetected(onBarcodeDetected);
                detectorAttached = false;
            }
            if (cameraActive) {
                Quagga.stop();
            }
            cameraActive = false;

            // Matikan track camera bila masih hidup
            const streamVideo = document.querySelector('#camera video');
            if (streamVideo && streamVideo.srcObject) {
                streamVideo.srcObject.getTracks().forEach(track => track.stop());
                streamVideo.srcObject = null;
            }
            
            console.log("Camera stopped");
            
            // Update UI
            if (startBtn) {
                startBtn.style.display = 'inline-block';
                startBtn.disabled = false;
                startBtn.innerHTML = '<i class="bx bx-camera"></i> Mulai Scanner';
            }
            
            if (stopBtn) {
                stopBtn.style.display = 'none';
                stopBtn.disabled = false;
                stopBtn.innerHTML = '<i class="bx bx-stop-circle"></i> Hentikan Scanner';
            }
        } catch (err) {
            console.error("Error stopping camera:", err);
            
            // Fallback: tetap update UI
            if (startBtn) {
                startBtn.style.display = 'inline-block';
                startBtn.disabled = false;
                startBtn.innerHTML = '<i class="bx bx-camera"></i> Mulai Scanner';
            }
            
            if (stopBtn) {
                stopBtn.style.display = 'none';
                stopBtn.disabled = false;
                stopBtn.innerHTML = '<i class="bx bx-stop-circle"></i> Hentikan Scanner';
            }
            
            if (!silent) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Terjadi error saat menghentikan kamera, silakan refresh halaman.',
                    confirmButtonColor: '#0d6efd'
                });
            }
        }
    }

    // Submit Barcode ke Server
    function submitBarcode(kodeTicket) {
        // Prevent double submit
        if (isSubmittingBarcode) {
            return;
        }
        
        isSubmittingBarcode = true;
        const resultContainer = document.getElementById('resultContainer');
        const resultContent = document.getElementById('resultContent');
        
        // Tampilkan loading
        resultContent.innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memproses barcode...</p>
            </div>
        `;
        resultContainer.style.display = 'block';
        
        fetch("{{ route('petugas.scan.validate') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                kode_tiket: kodeTicket
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || `HTTP error! status: ${response.status}`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Sukses check-in
                const attendee = data.data;
                resultContent.innerHTML = `
                    <div class="alert alert-success" role="alert">
                        <h5 class="alert-heading mb-3">✓ Check-in Berhasil!</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Nama Event:</strong><br>
                                    ${attendee.event || attendee.tiket.event.nama_event}
                                </p>
                                <p class="mb-2">
                                    <strong>Jenis Tiket:</strong><br>
                                    ${attendee.jenis_tiket || attendee.tiket.jenis_tiket}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Nama Peserta:</strong><br>
                                    ${attendee.nama || attendee.order_user.name}
                                </p>
                                <p class="mb-2">
                                    <strong>Waktu Check-in:</strong><br>
                                    ${attendee.waktu || attendee.waktu_checkin_formatted}
                                </p>
                            </div>
                        </div>
                    </div>
                `;
                
                // Update statistik
                loadStatistics();
                
                // Audio notification
                playSuccessSound();
            } else {
                // Error atau tiket sudah digunakan
                resultContent.innerHTML = `
                    <div class="alert alert-warning" role="alert">
                        <h5 class="alert-heading">⚠ Perhatian!</h5>
                        <p class="mb-0">${data.message}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            resultContent.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    <h5 class="alert-heading">✕ Error!</h5>
                    <p class="mb-0">${error.message}</p>
                </div>
            `;
        })
        .finally(() => {
            isSubmittingBarcode = false;
        });
    }

    // Load Statistics
    function loadStatistics() {
        fetch("{{ route('petugas.scan.stats') }}", {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('totalTiket').textContent = data.data.total_tiket || '-';
                document.getElementById('sudahCheckin').textContent = data.data.sudah_checkin || '-';
                document.getElementById('belumCheckin').textContent = data.data.belum_checkin || '-';
            }
        })
        .catch(error => console.error('Error loading statistics:', error));
    }

    // Reset Result
    function resetResult() {
        const resultContainer = document.getElementById('resultContainer');
        const resultContent = document.getElementById('resultContent');
        const cameraTarget = document.getElementById('camera');
        const startBtn = document.getElementById('startBtn');
        const stopBtn = document.getElementById('stopBtn');

        // stop scanner & camera stream secara aman
        stopCamera(true);

        // reset state scan
        lastScannedCode = null;
        isSubmittingBarcode = false;
        clearTimeout(scanTimeout);
        scanTimeout = null;

        // bersihkan hasil scan
        if (resultContainer) {
            resultContainer.style.display = 'none';
        }
        if (resultContent) {
            resultContent.innerHTML = '';
        }

        // bersihkan node video/canvas dari Quagga
        if (cameraTarget) {
            cameraTarget.innerHTML = '';
        }

        // reset tombol UI
        if (startBtn) {
            startBtn.style.display = 'inline-block';
            startBtn.disabled = false;
            startBtn.innerHTML = '<i class="bx bx-camera"></i> Mulai Scanner';
        }
        if (stopBtn) {
            stopBtn.style.display = 'none';
            stopBtn.disabled = false;
            stopBtn.innerHTML = '<i class="bx bx-stop-circle"></i> Hentikan Scanner';
        }

        // opsional: refresh statistik agar konsisten dengan state terbaru
        loadStatistics();
    }

    window.addEventListener('beforeunload', () => {
        stopCamera(true);
    });

    // Simple success sound (menggunakan Web Audio API)
    function playSuccessSound() {
        try {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
            
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
        } catch (e) {
            console.log('Audio tidak tersedia');
        }
    }
</script>
    @include('components.sweet-alert')
</body>
</html>
