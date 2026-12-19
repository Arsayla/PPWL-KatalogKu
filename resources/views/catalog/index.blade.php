
@extends('layouts.app')

@section('title', 'Katalog Produk UMKM | KatalogKu')

@section('body')

<header class="nav">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">Katalog<span>Ku.</span></a>
        <div class="links">
            <a href="#produk">Produk</a>
            <a href="#kontak">Kontak</a>
            <a class="btn" href="{{ route('login') }}">Admin</a>
        </div>
    </div>
</header>

<section class="hero">
    <div class="container">
        <div class="eyebrow">Dukung usaha lokal</div>
        <h1>Temukan produk lokal, dukung karya sekitar.</h1>
        <p class="muted">Jelajahi pilihan produk UMKM berkualitas dari pelaku usaha lokal.</p>
        <a class="btn" href="#produk">Jelajahi Produk</a>
    </div>
</section>

<main class="container section" id="produk">

    <div class="eyebrow">Katalog pilihan</div>
    <h2>Produk UMKM</h2>

    <form class="filters" method="GET">

        <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau deskripsi...">

        <select name="category">
            <option value="">Semua kategori</option>
            @foreach($categories as $c)
                <option value="{{ $c->slug }}" @selected(request('category') == $c->slug)>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>

        <select name="tag">
            <option value="">Semua tag</option>
            @foreach($tags as $t)
                <option value="{{ $t->slug }}" @selected(request('tag') == $t->slug)>
                    {{ $t->name }}
                </option>
            @endforeach
        </select>

        <input type="number" name="min_price" min="0"
            value="{{ request('min_price') }}" placeholder="Harga min">

        <input type="number" name="max_price" min="0"
            value="{{ request('max_price') }}" placeholder="Harga maks">

        <button class="btn">Filter</button>

        <select name="sort" onchange="this.form.submit()">
            <option value="">Terbaru</option>
            <option value="price_asc" @selected(request('sort') == 'price_asc')>
                Harga termurah
            </option>
            <option value="price_desc" @selected(request('sort') == 'price_desc')>
                Harga tertinggi
            </option>
        </select>

    </form>

    @if($items->count())

        <div class="grid">

            @foreach($items as $item)

                <a class="card" href="{{ route('catalog.show', $item) }}">

                    <div class="thumb">
                        @if($item->thumbnail)
                            <img src="{{ asset('storage/'.$item->thumbnail) }}"
                                style="width:100%;height:180px;object-fit:cover">
                        @else
                            🛍️
                        @endif
                    </div>

                    <div class="cardbody">

                        <span class="pill">{{ $item->category->name }}</span>

                        <h3>{{ $item->name }}</h3>

                        <p class="muted">{{ $item->short_description }}</p>

                        <div class="price">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </div>

                        <small class="muted">Stok: {{ $item->stock }}</small>

                    </div>

                </a>

            @endforeach

        </div>

        {{-- CUSTOM PAGINATION --}}
        <div style="
            margin-top: 28px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            font-size: 14px;
        ">

            @if($items->onFirstPage())

                <span style="
                    padding: 9px 16px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    color: #aaa;
                    background: #f5f5f5;
                    cursor: not-allowed;
                ">
                    ← Previous
                </span>

            @else

                <a href="{{ $items->previousPageUrl() }}"
                    style="
                        padding: 9px 16px;
                        border: 1px solid #810100;
                        border-radius: 8px;
                        color: #810100;
                        text-decoration: none;
                    ">
                    ← Previous
                </a>

            @endif

            <span style="color: #666;">
                Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
            </span>

            @if($items->hasMorePages())

                <a href="{{ $items->nextPageUrl() }}"
                    style="
                        padding: 9px 16px;
                        border: 1px solid #810100;
                        border-radius: 8px;
                        color: white;
                        background: #810100;
                        text-decoration: none;
                    ">
                    Next →
                </a>

            @else

                <span style="
                    padding: 9px 16px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    color: #aaa;
                    background: #f5f5f5;
                    cursor: not-allowed;
                ">
                    Next →
                </span>

            @endif

        </div>

        <p style="text-align:center; margin-top:12px; color:#777; font-size:13px;">
            Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }}
            dari {{ $items->total() }} produk
        </p>

    @else

        <div class="panel">
            Produk tidak ditemukan. Coba ubah kata kunci atau filter.
        </div>

    @endif

</main>

<section class="section" id="kontak" style="background:var(--cream)">
    <div class="container">

        <h2>Hubungi pengelola KatalogKu</h2>

        <form class="panel" method="POST" action="{{ route('contact.store') }}">
            @csrf

            <div class="formgrid">
                <input name="name" placeholder="Nama" required>
                <input type="email" name="email" placeholder="Email" required>
                <input class="full" name="subject" placeholder="Subjek" required>
                <textarea class="full" name="message" placeholder="Pesan" required></textarea>
                <button class="btn">Kirim Pesan</button>
            </div>
        </form>

        @if(session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

    </div>
</section>

<footer class="footer">
    <div class="container">
        © {{ date('Y') }} KatalogKu — Mendukung UMKM lokal.
    </div>
</footer>

@endsection
