@extends('layouts.main')

@section('content')

    
                    <form action="/wallets/{{ $wallet->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Nama Dompet</label>
                            <input type="text" name="name" value="{{ $wallet->name }}" class="form-control terminal-input" id="walletName" required placeholder="Misal: Bank Jago">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Saldo (Rp)</label>
                            <input type="number" name="balance" value="{{ $wallet->balance }}" class="form-control terminal-input" id="walletBalance" required placeholder="0">
                            <small class="text-muted">Mengubah saldo akan menyesuaikan Total Saldo utama Anda.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pilih Ikon</label>
                            <select class="form-select terminal-input" name="icon" id="walletIcon">
                                <option value="fa-wallet" {{ $wallet->icon == 'fa-wallet' ? 'selected' : ''}}>Dompet (Wallet)</option>
                                <option value="fa-building-columns" {{ $wallet->icon == 'fa-building-columns' ? 'selected' : ''}}>Bank (Building)</option>
                                <option value="fa-mobile-screen" {{ $wallet->icon == 'fa-mobile-screen' ? 'selected' : ''}}>E-Wallet (Mobile)</option>
                                <option value="fa-piggy-bank" {{ $wallet->icon == 'fa-piggy-bank' ? 'selected' : ''}}>Celengan (Piggy Bank)</option>
                                <option value="fa-credit-card" {{ $wallet->icon == 'fa-credit-card' ? 'selected' : ''}}>Kartu Kredit/Debit</option>
                            </select>
                        </div>
                        <button type="submit" class="btn terminal-btn w-100" id="walletSubmitBtn">[ UPDATE WALLET ]</button>
                    </form>
                </div>

@endsection