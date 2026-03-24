<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUANG - Tulis Uang (Terminal Edition)</title>

    <link href="https://fonts.googleapis.com/css2?family=Ubuntu+Mono:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Ubuntu Mono', monospace;
            background-color: #0a0a0a;
            color: #d4d4d4;
            overflow-x: hidden;
        }

        .text-green {
            color: #4af626;
        }

        .terminal-box,
        .terminal-card {
            border: 1px solid #333;
            background-color: #111;
            box-shadow: 5px 5px 0px #000;
        }

        .feature-item {
            border-left: 2px solid #4af626;
            padding-left: 15px;
            margin-bottom: 20px;
            transition: 0.3s;
            height: 100%;
        }

        .feature-item:hover {
            background-color: #1a1a1a;
            border-left: 2px solid #fff;
            transform: translateX(10px);
        }

        .btn-terminal-outline {
            background: transparent;
            color: #fff;
            border: 1px solid #fff;
            border-radius: 0;
            font-weight: bold;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-terminal-outline:hover {
            background: #fff;
            color: #000;
        }

        .blink {
            animation: blinker 1s linear infinite;
        }

        @keyframes blinker {
            50% {
                opacity: 0;
            }
        }

        /* Style Mockup */
        .mockup-window {
            border: 1px solid #444;
            border-radius: 5px;
            background: #000;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(74, 246, 38, 0.15);
        }

        .mockup-header {
            background: #222;
            padding: 8px 15px;
            border-bottom: 1px solid #444;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .mockup-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        /* Custom Terminal List for Mockup */
        .terminal-list .list-group-item {
            background-color: transparent;
            border-color: #333;
            color: #d4d4d4;
            padding: 10px 0;
        }

        /* --- MOBILE OPTIMIZATION (Media Queries) --- */
        @media (max-width: 768px) {
            .display-4 {
                font-size: 2.2rem;
            }

            /* Font Hero dikecilin dikit di HP */
            .mockup-window .p-4 {
                padding: 15px !important;
            }

            /* Padding mockup dikurangi biar muat */
            .mockup-window h2.display-6 {
                font-size: 1.8rem;
            }

            /* Saldo mockup dikecilin di HP */

            /* Agar list transaksi di HP tidak tabrakan kalau teksnya panjang */
            .terminal-list .list-group-item {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 5px;
            }

            .terminal-list .list-group-item>span {
                align-self: flex-start;
                font-size: 1.1rem;
            }

            /* Jarak antar fitur di HP */
            .feature-wrapper {
                margin-bottom: 25px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-dark bg-transparent pt-3 px-3 pt-md-4 px-md-4" data-aos="fade-down"
        data-aos-duration="1000">
        <div class="container-fluid flex-column flex-sm-row gap-3">
            <a class="navbar-brand fw-bold text-green m-0" href="#">
                <i class="fa-solid fa-terminal me-2"></i>TUANG_v1.0
            </a>
            <div class="d-flex gap-3 flex-wrap justify-content-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-light text-decoration-none">> return_to_dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-light text-decoration-none">> login</a>
                    <a href="{{ route('register') }}" class="text-green text-decoration-none fw-bold">> request_sudo</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <div class="container mt-4 mt-md-5 pt-2 pt-md-4">
        <div class="row align-items-center mb-5">
            <div class="col-lg-8 mx-auto text-center" data-aos="zoom-in" data-aos-duration="1200">
                <h1 class="display-4 fw-bold mb-3">
                    > root@tuang:~# <br class="d-md-none"> {{-- Break line khusus di HP --}}
                    <span class="text-light">tulis_uang</span><span class="blink text-green">_</span>
                </h1>
                <p class="lead text-muted mb-4 mb-md-5 fs-6 fs-md-5">
                    Aplikasi pencatatan keuangan berarsitektur murni untuk software engineer.
                    Tanpa grafik memusingkan, tanpa iklan. Hanya terminal, logika, dan angka.
                </p>
                {{-- Tombol Hero jadi stack ke bawah di HP (flex-column di mobile, flex-row di md) --}}
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 px-3 px-md-0">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-terminal-outline px-4 py-2 w-100 w-sm-auto"
                            style="background-color: #4af626; color: #000; border-color: #4af626;">[ OPEN_DASHBOARD ]</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-terminal-outline px-4 py-2 w-100 w-sm-auto"
                            style="background-color: #4af626; color: #000; border-color: #4af626;">[ INITIALIZE_ACCOUNT
                            ]</a>
                        <a href="{{ route('login') }}" class="btn btn-terminal-outline px-4 py-2 w-100 w-sm-auto">[
                            AUTH_LOGIN ]</a>
                    @endauth
                </div>
            </div>
        </div>

        {{-- APP MOCKUP / PREVIEW SECTION --}}
        <div class="row mt-5 pt-2 pt-md-4 justify-content-center" data-aos="fade-up" data-aos-duration="1500"
            data-aos-delay="200">
            <div class="col-lg-8 col-12 px-3 px-md-auto">
                <div class="text-center mb-2 text-muted small">> Executing ./tuang_dashboard.sh --preview</div>
                <div class="mockup-window">
                    <div class="mockup-header">
                        <div class="mockup-dot bg-danger"></div>
                        <div class="mockup-dot bg-warning"></div>
                        <div class="mockup-dot bg-success"></div>
                        <span class="text-muted ms-2 small d-none d-sm-inline">tuang-app-preview ~ bash</span>
                    </div>

                    <div class="p-4 bg-dark" style="font-size: 0.9rem;">

                        <div class="d-flex justify-content-between align-items-center mb-4 terminal-card p-2">
                            <button class="btn btn-sm terminal-btn border-0 text-muted" disabled><i
                                    class="fa-solid fa-chevron-left"></i></button>
                            <h6 class="m-0 fw-bold text-light" style="font-size: 0.9rem;">Maret 2026</h6>
                            <button class="btn btn-sm terminal-btn border-0 text-muted" disabled><i
                                    class="fa-solid fa-chevron-right"></i></button>
                        </div>

                        <div class="card terminal-card mb-3">
                            <div class="card-body text-center p-3">
                                <p class="text-muted mb-1" style="font-size: 0.8rem;">TOTAL SALDO</p>
                                <h2 class="display-6 m-0 text-light fw-bold">Rp 12.500.000</h2>
                            </div>
                        </div>

                        <div class="row g-2 g-md-3 mb-4">
                            <div class="col-6">
                                <div class="card terminal-card h-100">
                                    <div class="card-body p-2 text-center text-md-start">
                                        <small class="text-muted" style="font-size: 0.75rem;"><i
                                                class="fa-solid fa-arrow-down text-light"></i> MASUK</small>
                                        <p class="m-0 fw-bold mt-1 text-light fs-6 fs-md-5">Rp 5.250.000</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card terminal-card h-100">
                                    <div class="card-body p-2 text-center text-md-start">
                                        <small class="text-muted" style="font-size: 0.75rem;"><i
                                                class="fa-solid fa-arrow-up text-light"></i> KELUAR</small>
                                        <p class="m-0 fw-bold mt-1 text-light fs-6 fs-md-5">Rp 1.150.000</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <div class="card terminal-card h-100">
                                    <div class="card-header border-bottom-0 pt-3 pb-0">
                                        <h6 class="m-0 text-light" style="font-size: 0.85rem;">> visualisasi.pie</h6>
                                    </div>
                                    <div class="card-body">
                                        <div style="position: relative; height: 160px; width: 100%;"><canvas
                                                id="previewPie"></canvas></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card terminal-card h-100">
                                    <div class="card-header border-bottom-0 pt-3 pb-0">
                                        <h6 class="m-0 text-light" style="font-size: 0.85rem;">> arus_kas.line</h6>
                                    </div>
                                    <div class="card-body">
                                        <div style="position: relative; height: 160px; width: 100%;"><canvas
                                                id="previewLine"></canvas></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="mb-2 text-light" style="font-size: 0.85rem;">> cat transaksi_terakhir.log</h6>
                        <div class="list-group list-group-flush terminal-list">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-light">Gaji Bulanan IT Support</div>
                                    <small class="text-muted">2026-03-24 | <i
                                            class="fa-solid fa-wallet ms-1 me-1"></i> BCA</small>
                                </div>
                                <span class="text-light"><i class="fa-solid fa-plus me-1"></i> Rp 5.000.000</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-light">Langganan DigitalOcean</div>
                                    <small class="text-muted">2026-03-23 | <i
                                            class="fa-solid fa-credit-card ms-1 me-1"></i> Kartu Kredit</small>
                                </div>
                                <span class="text-muted"><i class="fa-solid fa-minus me-1"></i> Rp 150.000</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-light">Pindah Dana Darurat</div>
                                    <small class="text-muted">2026-03-22 | <i
                                            class="fa-solid fa-wallet ms-1 me-1"></i> BCA <i
                                            class="fa-solid fa-arrow-right mx-1"></i> <i
                                            class="fa-solid fa-piggy-bank me-1"></i> Tabungan</small>
                                </div>
                                <span class="text-light"><i class="fa-solid fa-right-left me-1"></i> Rp
                                    1.000.000</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- FEATURES SECTION (LENGKAP 6 FITUR) --}}
        <div class="row mt-5 pt-4 pb-5 justify-content-center">
            <div class="col-lg-10 col-12 px-4 px-md-3">
                {{-- Tambahan p-4 p-md-5 agar bagian dalam kotak lebih lega --}}
                <div class="terminal-box p-4 p-md-5" data-aos="fade-up" data-aos-duration="1000">

                    {{-- Tambahan pb-3 dan mb-5 agar jarak judul ke konten lebih jauh --}}
                    <div class="border-bottom border-secondary pb-3 mb-5">
                        <span class="text-muted">> cat features.txt</span>
                    </div>

                    {{-- Tambahan g-4 (gap) dan gy-md-5 (gap vertikal) agar fitur tidak saling dempet --}}
                    <div class="row g-4 gy-md-5">

                        <div class="col-12 col-md-4 feature-wrapper" data-aos="fade-up" data-aos-delay="100">
                            <div class="feature-item h-100">
                                {{-- Tambahan mb-3 untuk jarak ikon ke teks, dan lh-lg untuk spasi paragraf --}}
                                <h5 class="text-green mb-3"><i class="fa-solid fa-chart-line me-2"></i>Real-time
                                    Dashboard</h5>
                                <p class="text-muted small lh-lg m-0">Pantau total saldo, arus kas masuk, dan
                                    pengeluaran secara langsung tanpa delay. Analitik presisi tinggi.</p>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 feature-wrapper" data-aos="fade-up" data-aos-delay="200">
                            <div class="feature-item h-100">
                                <h5 class="text-green mb-3"><i class="fa-solid fa-wallet me-2"></i>Multi-Wallet System
                                </h5>
                                <p class="text-muted small lh-lg m-0">Kelola saldo tak terbatas. Dari Cash, BCA, hingga
                                    e-Wallet. Semua sumber dana terlacak terpisah.</p>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 feature-wrapper" data-aos="fade-up" data-aos-delay="300">
                            <div class="feature-item h-100">
                                <h5 class="text-green mb-3"><i class="fa-solid fa-right-left me-2"></i>Double-Entry
                                    Transfer</h5>
                                <p class="text-muted small lh-lg m-0">Pemindahan buku antar dompet otomatis tanpa
                                    merusak kalkulasi Pemasukan dan Pengeluaran utama.</p>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 feature-wrapper" data-aos="fade-up" data-aos-delay="400">
                            <div class="feature-item h-100">
                                <h5 class="text-green mb-3"><i class="fa-solid fa-tags me-2"></i>Smart Kategorisasi
                                </h5>
                                <p class="text-muted small lh-lg m-0">Kelompokkan setiap transaksi ke dalam kategori
                                    spesifik untuk memudahkan audit pengeluaran bulanan.</p>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 feature-wrapper" data-aos="fade-up" data-aos-delay="500">
                            <div class="feature-item h-100">
                                <h5 class="text-green mb-3"><i class="fa-solid fa-shield-halved me-2"></i>Secure
                                    Instance</h5>
                                <p class="text-muted small lh-lg m-0">Sistem otentikasi mandiri. Setiap entri data
                                    dienkripsi dan diisolasi dengan ID pengguna masing-masing.</p>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 feature-wrapper" data-aos="fade-up" data-aos-delay="600">
                            <div class="feature-item h-100">
                                <h5 class="text-green mb-3"><i class="fa-solid fa-code me-2"></i>Terminal-Driven UI
                                </h5>
                                <p class="text-muted small lh-lg m-0">Antarmuka berbasis teks dengan warna monokrom
                                    beraksen hijau. Ringan, super cepat, dan bebas distraksi.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="text-center mt-3 mb-4 text-muted small px-3" data-aos="fade-in">
            &copy; {{ date('Y') }} TUANG Project. All rights reserved.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Animasi AOS
        AOS.init({
            once: true,
            offset: 30
        });

        document.addEventListener('DOMContentLoaded', function() {
            // DUMMY DATA UNTUK MOCKUP PIE CHART
            const pieCanvas = document.getElementById('previewPie');
            if (pieCanvas) {
                new Chart(pieCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Makan', 'Transport', 'Server', 'Lainnya'],
                        datasets: [{
                            data: [500000, 200000, 150000, 300000],
                            backgroundColor: ['#d4d4d4', '#aaaaaa', '#777777', '#444444'],
                            borderColor: '#111',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    color: '#888',
                                    font: {
                                        family: "'Ubuntu Mono', monospace",
                                        size: 10
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // DUMMY DATA UNTUK MOCKUP LINE CHART
            const lineCanvas = document.getElementById('previewLine');
            if (lineCanvas) {
                new Chart(lineCanvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: ['18', '19', '20', '21', '22', '23',
                        '24'], // Diperpendek teksnya biar aman di HP
                        datasets: [{
                                label: 'In',
                                data: [0, 0, 50000, 0, 0, 0, 5000000],
                                borderColor: '#d4d4d4',
                                backgroundColor: 'rgba(212, 212, 212, 0.1)',
                                borderWidth: 2,
                                tension: 0.4,
                                fill: true
                            },
                            {
                                label: 'Out',
                                data: [120000, 50000, 0, 75000, 100000, 150000, 0],
                                borderColor: '#555555',
                                backgroundColor: 'rgba(85, 85, 85, 0.1)',
                                borderWidth: 2,
                                tension: 0.4,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                display: false
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#888',
                                    font: {
                                        family: "'Ubuntu Mono', monospace",
                                        size: 10
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>

</html>
