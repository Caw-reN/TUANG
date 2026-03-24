<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUANG - Dompet & Kategori</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar navbar-dark d-md-none border-bottom border-secondary mb-3">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1 prompt">user@tuang:~$</span>
            <button class="btn terminal-btn btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarTree">
                <i class="fa-solid fa-bars"></i> ls
            </button>
        </div>
    </nav>

    <div class="container-fluid p-0">
        <div class="row g-0">
            
            <aside class="col-md-4 col-lg-3 offcanvas-md offcanvas-start terminal-sidebar p-3" id="sidebarTree">
                <div class="offcanvas-header d-md-none border-bottom border-secondary mb-3">
                    <h5 class="offcanvas-title">> tree ./tuang_app</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebarTree"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column">
                    <p class="text-muted mb-2 d-none d-md-block">> tree ./tuang_app</p>
                    <ul class="file-tree list-unstyled">
                        <li class="fw-bold text-light">📁 root/</li>
                        <li>├── <span><i class="fa-regular fa-folder-open"></i> views/</span>
                            <ul class="list-unstyled ms-3">
                                <li><a {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ url('/dashboard') }}" class="nav-link">├── dashboard.sh</a></li>
                                <li><a {{ request()->is('wallets*') ? 'active' : '' }}" href="{{ url('/wallets') }}" class="nav-link">├── dompet.conf</a></li>
                                <li><a {{ request()->is('categories*') ? 'active' : '' }}" href="{{ url('/categories') }}" class="nav-link">├── kategori.conf</a></li>
                                <li><a {{ request()->is('history*') ? 'active' : '' }}" href="{{ url('/transactions') }}" class="nav-link">├── riwayat.log</a></li>
                                <li><a href="#" class="nav-link text-muted">└── laporan.log (wip)</a></li>
                            </ul>
                        </li>
                        <li>└── <span><i class="fa-solid fa-gear"></i> settings.ini</span></li>
                    </ul>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0 p-0">
                    @csrf
                    <button type="submit" class="btn terminal-btn text-danger w-100 text-start" style="background-color: transparent; border: none;">
                        > exit / logout
                    </button>
                </form>
            </aside>

            <main class="col-md-8 col-lg-9 ms-sm-auto p-3 app-container" id="main-content">

                @if (session()->has('success'))
                    <div class="position-fixed top-0 end-0 p-4" style="z-index: 9999;">
                        <div id="floating-alert" class="alert alert-success d-flex align-items-center shadow-lg terminal-alert" role="alert">
                            <i class="fas fa-check-circle fs-4 me-3"></i> 
                            <div>
                                {{ session('success') }}
                            </div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @yield('content')

            </main>
        </div>
    </div>

    @yield('modal')
    @if(!Request::is('transactions/create') && !Request::is('transactions/*/edit'))
        <a href="{{ url('/transactions/create') }}" class="btn fab-btn shadow-lg">
            <i class="fa-solid fa-plus"></i>
        </a>
    @endif
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src=" {{ asset('js/script.js') }} "></script>
    @stack('script')
</body>
</html>
