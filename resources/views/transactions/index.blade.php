@extends('layouts.main')

@section('content')
    <header class="mb-4 terminal-header">
        <p class="m-0"><span class="prompt">user@tuang:~/views$</span> cat riwayat.log</p>
    </header>

    <div class="mb-4">
        <div class="input-group">
            <span class="input-group-text terminal-input border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="text" id="searchTx" class="form-control terminal-input border-start-0 ps-0"
                placeholder="Grep transaksi berdasarkan catatan...">
        </div>
    </div>

    <div class="card terminal-card">
        <div class="card-header border-bottom-0 pt-3 pb-0">
            <h6 class="m-0">[ ALL TRANSACTIONS ]</h6>
        </div>
        <div class="card-body">
            @foreach ($transactions as $transaction)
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


                {{-- modal detail transaksi --}}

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
