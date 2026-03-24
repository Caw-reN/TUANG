@extends('layouts.main')

@section('content')
    <header class="mb-4 terminal-header">
        <p class="m-0"><span class="prompt">user@tuang:~/views$</span> ./dashboard.sh</p>
        <h1 class="h4 mt-2">TUANG [Tulis Uang]</h1>
    </header>

    @php
        $prev_month = $month == 1 ? 12 : $month - 1;
        $prev_year = $month == 1 ? $year - 1 : $year;

        $next_month = $month == 12 ? 1 : $month + 1;
        $next_year = $month == 12 ? $year + 1 : $year;

        $display_date = date('F Y', mktime(0, 0, 0, $month, 10, $year));
    @endphp
    <div class="d-flex justify-content-between align-items-center mb-4 terminal-card p-2">
        <a href="{{ url('/dashboard?month=' . $prev_month . '&year=' . $prev_year) }}"
            class="btn btn-sm terminal-btn border-0">
            <i class="fa-solid fa-chevron-left"></i>
        </a>
        <h6 class="m-0 fw-bold text-light" id="currentMonthDisplay">{{ $display_date }}</h6>
        <a href="{{ url('/dashboard?month=' . $next_month . '&year=' . $next_year) }}"
            class="btn btn-sm terminal-btn border-0">
            <i class="fa-solid fa-chevron-right"></i>
        </a>
    </div>

    <div class="card terminal-card mb-3">
        <div class="card-body text-center">
            <p class="text-muted mb-1">TOTAL SALDO</p>
            <h2 class="display-6 m-0" id="total-balance">Rp {{ number_format($total_balance, 0, ',', '.') }}</h2>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="card terminal-card h-100">
                <div class="card-body p-2">
                    <small class="text-muted"><i class="fa-solid fa-arrow-down text-light"></i> MASUK</small>
                    <p class="m-0 fw-bold mt-1" id="total-income">Rp {{ number_format($total_income, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card terminal-card h-100">
                <div class="card-body p-2">
                    <small class="text-muted"><i class="fa-solid fa-arrow-up text-light"></i> KELUAR</small>
                    <p class="m-0 fw-bold mt-1" id="total-expense">Rp {{ number_format($total_expense, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card terminal-card mb-4">
        <div class="card-header border-bottom-0 pt-3 pb-0">
            <h6 class="m-0">> visualisasi_kategori.pie</h6>
        </div>
        <div class="card-body">
            @if (count($pie_data) > 0)
                {{-- Jika ada data, tampilkan Canvas --}}
                <div style="position: relative; height: 250px; width: 100%;">
                    <canvas id="spendingChart"></canvas>
                </div>
            @else
                {{-- Jika kosong, tampilkan pesan ala Terminal --}}
                <div style="height: 250px;" class="d-flex flex-column align-items-center justify-content-center">
                    <i class="fa-solid fa-chart-pie fa-3x text-muted mb-3"></i>
                    <p class="text-muted m-0">> null_exception: data pengeluaran tidak ditemukan.</p>
                </div>
            @endif
        </div>
    </div>

    <div class="card terminal-card mb-4">
        <div class="card-header border-bottom-0 pt-3 pb-0">
            <h6 class="m-0">> arus_kas_7_hari.line</h6>
        </div>
        <div class="card-body">
            <div style="position: relative; height: 250px; width: 100%;">
                <canvas id="cashFlowChart"></canvas>
            </div>
        </div>
    </div>
    <div class="mb-5 pb-4">
        <h6 class="mb-3">> cat transaksi_terakhir.log</h6>
        <div class="card-body">
            @foreach ($recent_transactions as $transaction)
                <div id="history-list" class="list-group list-group-flush terminal-list">
                    <div class="list-group-item d-flex justify-content-between align-items-center" style="cursor: pointer;"
                        data-bs-toggle="modal" data-bs-target="#detailModal{{ $transaction->id }}">

                        <div>
                            <div class="fw-bold">{{ $transaction->note }}</div>
                            <small class="text-muted">
                                {{ $transaction->date }} | 
                                @if($transaction->type == 'transfer')
                                    <i class="fa-solid {{ $transaction->wallet->icon }} ms-1 me-1"></i> {{ $transaction->wallet->name }}
                                    <i class="fa-solid fa-arrow-right mx-1"></i>
                                    <i class="fa-solid {{ $transaction->toWallet->icon ?? 'fa-wallet' }} me-1"></i> {{ $transaction->toWallet->name }}
                                @else
                                    <i class="fa-solid {{ $transaction->wallet->icon }} ms-1 me-1"></i> {{ $transaction->wallet->name }}
                                @endif
                            </small>
                        </div>
                        @if($transaction->type == 'transfer')
                            <span class="text-light">
                                <i class="fa-solid fa-right-left me-1"></i>
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>
                        @elseif($transaction->type == 'income')
                            <span class="text-light">
                                <i class="fa-solid fa-plus me-1"></i>
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="text-muted">
                                <i class="fa-solid fa-minus me-1"></i>
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>
                        @endif

                    </div>
                </div>

                <div class="modal fade" id="detailModal{{ $transaction->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content terminal-modal">
                            <div class="modal-header border-secondary">
                                <h5 class="modal-title">> cat detail_transaksi.txt</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-0">
                                <ul class="list-group list-group-flush terminal-list" id="detail-tx-content">
                                    <li class="list-group-item d-flex justify-content-between px-3">
                                        <span class="text-muted">ID Tuang</span>
                                        <span class="fw-bold">{{ $transaction->id }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between px-3">
                                        <span class="text-muted">Tanggal</span>
                                        <span class="fw-bold">{{ $transaction->date }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between px-3">
                                        <span class="text-muted">Tipe</span>
                                        <span class="fw-bold text-uppercase">{{ $transaction->type }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between px-3">
                                        <span class="text-muted">Kategori</span>
                                        <span class="fw-bold">{{ $transaction->category->name ?? '-' }}</span>
                                    </li>

                                    @if($transaction->type == 'transfer')
                                        <li class="list-group-item d-flex justify-content-between px-3">
                                            <span class="text-muted">Dari Dompet</span>
                                            <span class="fw-bold text-danger">{{ $transaction->wallet->name }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between px-3">
                                            <span class="text-muted">Ke Dompet</span>
                                            <span class="fw-bold text-success">{{ $transaction->toWallet->name }}</span>
                                        </li>
                                    @else
                                        <li class="list-group-item d-flex justify-content-between px-3">
                                            <span class="text-muted">Sumber Dana</span>
                                            <span class="fw-bold">{{ $transaction->wallet->name }}</span>
                                        </li>
                                    @endif

                                    <li class="list-group-item d-flex justify-content-between px-3">
                                        <span class="text-muted">Keterangan</span>
                                        <span class="fw-bold">{{ $transaction->note ?? '-' }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between px-3 border-bottom-0">
                                        <span class="text-muted">Jumlah</span>
                                        {{-- Perbaikan sintaks Blade untuk class text --}}
                                        <span class="fw-bold {{ $transaction->type == 'income' || $transaction->type == 'transfer' ? 'text-light' : 'text-muted' }} fs-5">
                                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="modal-footer border-secondary d-flex flex-column">
                                
                                <div class="w-100 d-flex gap-2 mb-2">
                                    @if($transaction->type != 'transfer')
                                        <a href="{{ url('/transactions/' . $transaction->id . '/edit') }}"
                                            class="btn btn-sm terminal-btn w-50"
                                            style="background-color: transparent !important; border: 1px solid #ffffff !important; color: #ffffff !important; border-radius: 0;">
                                            [ EDIT ]
                                        </a>
                                    @else
                                        
                                        <button type="button" class="btn btn-sm terminal-btn w-50 text-secondary" disabled
                                            style="background-color: transparent !important; border: 1px solid #444444 !important; color: #666666 !important; cursor: not-allowed; border-radius: 0;"
                                            title="> sys.info: Transaksi transfer tidak dapat diedit. Silakan hapus dan buat ulang.">
                                            [ NO_EDIT ]
                                        </button>
                                    @endif

                                    <form action="{{ url('/transactions/' . $transaction->id) }}" method="POST" class="w-50 m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm terminal-btn w-100"
                                            style="background-color: transparent !important; border: 1px solid #ffffff !important; color: #ffffff !important; border-radius: 0;"
                                            onclick="return confirm('> sys.warning: Yakin hapus transaksi ini? Saldo akan dikembalikan.')">
                                            [ DELETE ]
                                        </button>
                                    </form>
                                </div>

                                {{-- Baris Bawah: Tombol Close --}}
                                <button type="button" class="btn btn-sm terminal-btn w-100 fw-bold" data-bs-dismiss="modal"
                                    style="background-color: #ffffff !important; color: #000000 !important; border: 1px solid #ffffff !important; border-radius: 0;">
                                    [ CLOSE ]
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach


        </div>
    </div>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- 1. INISIALISASI PIE CHART (VISUALISASI KATEGORI) ---
            const pieCanvas = document.getElementById('spendingChart');

            // Pengecekan: Pastikan canvas-nya ada dan data tidak kosong
            if (pieCanvas) {
                // Mengubah array PHP menjadi format array Javascript
                const labels = {!! json_encode($pie_labels) !!};
                const dataValues = {!! json_encode($pie_data) !!};

                new Chart(pieCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: dataValues,
                            // Tema warna khas Terminal/Monokrom
                            backgroundColor: ['#d4d4d4', '#aaaaaa', '#777777', '#444444',
                                '#222222'
                            ],
                            borderColor: '#1a1a1a',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#888',
                                    font: {
                                        family: "'Ubuntu Mono', monospace"
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // --- 2. INISIALISASI LINE CHART (ARUS KAS 7 HARI) ---
            const lineCanvas = document.getElementById('cashFlowChart');

            if (lineCanvas) {
                const lineLabels = {!! json_encode($line_labels) !!};
                const incomeData = {!! json_encode($income_data) !!};
                const expenseData = {!! json_encode($expense_data) !!};

                new Chart(lineCanvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: lineLabels, // Tanggal 7 hari terakhir
                        datasets: [{
                                label: 'Pemasukan',
                                data: incomeData,
                                borderColor: '#d4d4d4', // Putih/Abu terang
                                backgroundColor: 'rgba(212, 212, 212, 0.1)',
                                borderWidth: 2,
                                tension: 0.4, // Bikin garisnya melengkung halus
                                fill: true
                            },
                            {
                                label: 'Pengeluaran',
                                data: expenseData,
                                borderColor: '#555555', // Abu gelap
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
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: '#333333'
                                },
                                ticks: {
                                    color: '#888',
                                    font: {
                                        family: "'Ubuntu Mono', monospace"
                                    },
                                    callback: function(value) {
                                        if (value === 0) return '0';
                                        return 'Rp ' + (value / 1000) + 'k'; // Format ribuan jadi 'k'
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#888',
                                    font: {
                                        family: "'Ubuntu Mono', monospace"
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    color: '#888',
                                    font: {
                                        family: "'Ubuntu Mono', monospace"
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
