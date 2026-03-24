@extends('layouts.main')

@section('content')
    <header class="mb-4 terminal-header">
        <p class="m-0"><span class="prompt">user@tuang:~/views$</span> cat dompet_kategori.conf</p>
    </header>

    <div class="card terminal-card mb-4">
        <div class="card-header border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
            <h6 class="m-0">[ WALLETS ]</h6>
            <button class="btn btn-sm terminal-btn me-2" data-bs-toggle="modal" data-bs-target="#walletModal">
                <i class="fa-solid fa-plus"></i> Dompet
            </button>
            <button class="btn btn-sm terminal-btn" data-bs-toggle="modal" data-bs-target="#transferModal">
                <i class="fa-solid fa-right-left"></i> Transfer
            </button>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush terminal-list" id="wallet-list">

                @foreach ($wallets as $wallet)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fa-solid {{ $wallet->icon }} text-muted me-2"></i> {{ $wallet->name }}
                        </span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold me-3">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</span>
                            <a href="/wallets/{{ $wallet->id }}/edit">
                                <button class="btn btn-sm btn-outline-secondary border-0" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                            </a>

                            <form action="/wallets/{{ $wallet->id }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus dompet ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger border-0" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>

                        </div>
                    </li>
                @endforeach

            </ul>
        </div>
    </div>

    <div class="card terminal-card">
        <div class="card-header border-bottom-0 pt-3 pb-0">
            <h6 class="m-0">[ CATEGORIES ]</h6>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2" id="category-list">
            </div>
        </div>
    </div>
@endsection


@section('modal')
    <div class="modal fade" id="transferModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content terminal-modal">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">> mv_funds.sh</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="/wallets/transfer" method="POST" id="transferForm">
                        @csrf
                        @method('POST')
                        <div class="mb-3">
                            <label class="form-label">Dari Dompet</label>
                            <select name="wallet_id" class="form-select terminal-input" id="transferFrom">
                                <option value="" selected disabled>/Dompet_sumber</option>
                                @foreach ($wallets as $wallet)
                                    <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ke Dompet</label>
                            <select name="to_wallet_id" class="form-select terminal-input" id="transferTo">
                                <option value="" selected disabled>/Dompet_tujuan</option>
                                @foreach ($wallets as $wallet)
                                    <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nominal (Rp)</label>
                            <input type="number" name="amount" class="form-control terminal-input" id="transferAmount" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <input name="note" type="text" class="form-control terminal-input" id="txNote" required placeholder="Misal: Makan Siang">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Transaksi</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <button type="submit" class="btn terminal-btn w-100">[ EXECUTE TRANSFER ]</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="walletModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content terminal-modal">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="walletModalTitle">> mkdir dompet_baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="/wallets" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Dompet</label>
                            <input type="text" name="name" class="form-control terminal-input" id="walletName"
                                required placeholder="Misal: Bank Jago">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Saldo (Rp)</label>
                            <input type="number" name="balance" class="form-control terminal-input" id="walletBalance"
                                required placeholder="0">
                            <small class="text-muted">Mengubah saldo akan menyesuaikan Total Saldo utama Anda.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pilih Ikon</label>
                            <select class="form-select terminal-input" name="icon" id="walletIcon">
                                <option value="fa-wallet">Dompet (Wallet)</option>
                                <option value="fa-building-columns">Bank (Building)</option>
                                <option value="fa-mobile-screen">E-Wallet (Mobile)</option>
                                <option value="fa-piggy-bank">Celengan (Piggy Bank)</option>
                                <option value="fa-credit-card">Kartu Kredit/Debit</option>
                            </select>
                        </div>
                        <button type="submit" class="btn terminal-btn w-100" id="walletSubmitBtn">[ CREATE WALLET
                            ]</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
