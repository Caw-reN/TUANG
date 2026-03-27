@extends('layouts.main')

@section('content')
    <header class="mb-4 terminal-header">
        <p class="m-0"><span class="prompt">user@tuang:~/views$</span> insert_tx.sh</p>
    </header>
    <div class="card terminal-card">
        <div class="card-header border-bottom-0 pt-3 pb-0">
            <h6 class="m-0">[ CREATE TRANSACTION ]</h6>
        </div>
        <div class="card-body">
            <div class="list-group list-group-flush terminal-list">
                <form action="/transactions" method="POST" id="transactionForm">
                    @csrf
                    @method('POST')
                        <div class="mb-3">
                            <label class="form-label">Tipe</label>
                            <select name="type" required class="form-select terminal-input" id="txType">
                                <option value="" selected disabled>/pilih_tipe_transaksi</option>`
                                <option value="expense">Pengeluaran</option>
                                <option value="income">Pemasukan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nominal (Rp)</label>
                            <input name="amount" type="number" class="form-control terminal-input" id="txAmount" required placeholder="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sumber Dana</label>
                            <select name="wallet_id" required class="form-select terminal-input" id="txWallet">
                                <option value="" selected disabled>/pilih_sumber_dana</option>`
                                @foreach ($wallets as $wallet)
                                    <option value="{{ $wallet->id }}">{{ $wallet->name }} - Rp {{ number_format($wallet->balance, 0, ',', '.') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select terminal-input" id="txCategory" required>
                                <option value="" selected disabled>/pilih_kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <input name="note" type="text" class="form-control terminal-input" id="txNote" required placeholder="Misal: Makan Siang">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Transaksi</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <button type="submit" class="btn terminal-btn w-100">[ EXECUTE ]</button>
                    </form>
            </div>
        </div>
    </div>
@endsection