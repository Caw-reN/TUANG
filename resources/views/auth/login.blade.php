@extends('layouts.auth')

@section('title', 'TUANG - Login Sistem')

@section('content')
<div class="card terminal-card" style="width: 100%; max-width: 400px; margin: 15px;">
    <div class="card-header border-bottom-0 pt-4 pb-0 text-center">
        <h4 class="mb-0 prompt">> ./auth_login.sh</h4>
        <p class="text-muted mt-2 mb-2">TUANG [Tulis Uang] Access Panel</p>
    </div>
    <div class="card-body p-4">
        
        @if(session('error'))
            <div class="alert alert-danger terminal-input py-2 px-3 mb-3" style="font-size: 0.9rem;">
                > sys.denied: {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label"><i class="fa-solid fa-user text-muted me-2"></i>User / Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control terminal-input @error('email') is-invalid @enderror" required placeholder="admin@tuang.local">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label"><i class="fa-solid fa-key text-muted me-2"></i>Password</label>
                <input type="password" name="password" class="form-control terminal-input" required placeholder="********">
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input terminal-input" type="checkbox" name="remember" id="rememberMe">
                    <label class="form-check-label text-muted" style="font-size: 0.9rem;" for="rememberMe">
                        Keep session
                    </label>
                </div>
            </div>

            <button type="submit" class="btn terminal-btn w-100 mb-4">[ EXECUTE LOGIN ]</button>
            
            <div class="text-center">
                <small class="text-muted">Akses ditolak? <a href="{{ route('register') }}" class="text-light fw-bold">Request sudo (Daftar)</a></small>
            </div>
        </form>

    </div>
</div>
@endsection