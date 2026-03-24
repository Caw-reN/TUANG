@extends('layouts.main')

@section('content')
    <form action="/categories/{{ $category->id }}" method="POST" id="categoryForm">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" value="{{ $category->name }}" name="name" class="form-control terminal-input" id="categoryName" required placeholder="Misal: Belanja Bulanan">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pilih Ikon</label>
                            <select class="form-select terminal-input" name="icon" id="categoryIcon">
                                <option value="fa-utensils"{{ $category->icon == 'fa-utensils' ? 'selected' : '' }}>Makan & Minum (Utensils)</option>
                                <option value="fa-gas-pump" {{ $category->icon == 'fa-gas-pump' ? 'selected' : '' }}>Transportasi (Gas Pump)</option>
                                <option value="fa-cart-shopping" {{ $category->icon =='fa-cart-shopping' ? 'selected' : '' }}>Belanja (Cart)</option>
                                <option value="fa-file-invoice-dollar" {{ $category->icon == 'fa-file-invoice-dollar' ? 'selected' : '' }}>Tagihan (Invoice)</option>
                                <option value="fa-gamepad" {{ $category->icon == 'fa-gamepad'? 'selected' : '' }}>Hiburan (Gamepad)</option>
                                <option value="fa-heart-pulse" {{ $category->icon == 'fa-heart-pulse'? 'selected' : '' }}>Kesehatan (Heart)</option>
                                <option value="fa-graduation-cap" {{ $category->icon == 'fa-graduation-cap'? 'selected' : '' }}>Pendidikan (Edu)</option>
                                <option value="fa-house" {{ $category->icon == 'fa-house'? 'selected' : '' }}>Rumah Tangga (House)</option>
                                <option value="fa-money-bill-trend-up" {{ $category->icon == 'fa-money-bill-trend-up'? 'selected' : '' }}>Investasi (Trend Up)</option>
                                <option value="fa-mug-hot" {{ $category->icon == 'fa-mug-hot'? 'selected' : '' }}>Kopi / Nongkrong (Mug Hot)</option>
                                <option value="fa-youtube" {{ $category->icon == 'fa-youtube'? 'selected' : '' }}>YouTube / Video (YouTube)</option>
                                <option value="fa-cloud" {{ $category->icon == 'fa-cloud'? 'selected' : '' }}>Penyimpanan / iCloud (Cloud)</option>
                                <option value="fa-wifi" {{ $category->icon == 'fa-wifi'? 'selected' : '' }}>Internet & WiFi (WiFi)</option>
                                <option value="fa-signal" {{ $category->icon == 'fa-signal'? 'selected' : '' }}>Paket Data / Pulsa (Signal)</option>
                                <option value="fa-repeat" {{ $category->icon == 'fa-repeat'? 'selected' : '' }}>Langganan Rutin (Repeat)</option>
                                <option value="fa-box-open" {{ $category->icon == 'fa-box-open'? 'selected' : '' }}>Lain-lain (Box)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn terminal-btn w-100" id="categorySubmitBtn">[ SAVE CATEGORY ]</button>
                    </form>
@endsection