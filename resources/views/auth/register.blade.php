@extends('layouts.auth')

@section('title', 'TUANG - Request Access')

@section('content')
<div class="card terminal-card" style="width: 100%; max-width: 450px; margin: 15px;">
    <div class="card-header border-bottom-0 pt-4 pb-0 text-center">
        <h4 class="mb-0 prompt">> useradd --new</h4>
        <p class="text-muted mt-2 mb-2">Create New Instance</p>
    </div>
    <div class="card-body p-4">
        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label class="form-label">Nama Depan</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control terminal-input @error('first_name') is-invalid @enderror" required placeholder="John">
                    @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-6">
                    <label class="form-label">Nama Belakang</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control terminal-input @error('last_name') is-invalid @enderror" placeholder="Doe (Opsional)">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control terminal-input @error('email') is-invalid @enderror" required placeholder="john@domain.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row g-2 mb-4">
                <div class="col-6">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control terminal-input @error('password') is-invalid @enderror" required placeholder="********">
                </div>
                <div class="col-6">
                    <label class="form-label">Konfirmasi</label>
                    <input type="password" name="password_confirmation" class="form-control terminal-input" required placeholder="********">
                </div>
                @error('password') <div class="text-danger mt-1" style="font-size: 0.8rem;">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn terminal-btn w-100 mb-4">[ INITIALIZE ACCOUNT ]</button>
            
            <div class="text-center">
                <small class="text-muted">Sudah punya akses? <a href="{{ route('login') }}" class="text-light fw-bold">Login root</a></small>
            </div>
        </form>

    </div>
</div>
@endsection