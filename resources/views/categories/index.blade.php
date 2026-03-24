@extends('layouts.main')

@section('content')
    <header class="mb-4 terminal-header">
        <p class="m-0"><span class="prompt">user@tuang:~/views$</span> cat kategori.conf</p>
    </header>

    <div class="card terminal-card mb-4">
        <div class="card-header border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
            <h6 class="m-0">[ CATEGORIES ]</h6>
            <button class="btn btn-sm terminal-btn" data-bs-toggle="modal" data-bs-target="#categoryModal">
                <i class="fa-solid fa-plus"></i> Kategori
            </button>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush terminal-list" id="category-crud-list">

                @foreach ($categories as $category)

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fa-solid {{ $category->icon }} text-muted me-3"></i>
                        <span class="fw-bold">
                            {{ $category->name }}
                        </span>
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <a href="/categories/{{ $category->id }}/edit" class="btn btn-sm btn-outline-secondary border-0">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="/categories/{{ $category->id }} class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger border-0"  title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection


@section('modal')
    <div class="modal fade" id="categoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content terminal-modal">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="categoryModalTitle">> nano kategori.conf</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="/categories" method="POST" id="categoryForm">
                        @csrf
                        @method('POST')
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="name" class="form-control terminal-input" id="categoryName" required placeholder="Misal: Belanja Bulanan">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pilih Ikon</label>
                            <select class="form-select terminal-input" name="icon" id="categoryIcon">
                                <option value="fa-utensils">Makan & Minum (Utensils)</option>
                                <option value="fa-gas-pump">Transportasi (Gas Pump)</option>
                                <option value="fa-cart-shopping">Belanja (Cart)</option>
                                <option value="fa-file-invoice-dollar">Tagihan (Invoice)</option>
                                <option value="fa-gamepad">Hiburan (Gamepad)</option>
                                <option value="fa-heart-pulse">Kesehatan (Heart)</option>
                                <option value="fa-graduation-cap">Pendidikan (Edu)</option>
                                <option value="fa-house">Rumah Tangga (House)</option>
                                <option value="fa-money-bill-trend-up">Investasi (Trend Up)</option>
                                <option value="fa-mug-hot">Kopi / Nongkrong (Mug Hot)</option>
                                <option value="fa-youtube">YouTube / Video (YouTube)</option>
                                <option value="fa-cloud">Penyimpanan / iCloud (Cloud)</option>
                                <option value="fa-wifi">Internet & WiFi (WiFi)</option>
                                <option value="fa-signal">Paket Data / Pulsa (Signal)</option>
                                <option value="fa-repeat">Langganan Rutin (Repeat)</option>
                                <option value="fa-box-open">Lain-lain (Box)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn terminal-btn w-100" id="categorySubmitBtn">[ SAVE CATEGORY ]</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection