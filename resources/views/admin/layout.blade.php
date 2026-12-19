
@extends('layouts.app')

@section('body')
<div class="admin">
    <aside class="side">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            Katalog<span>Ku.</span>
        </a>

        <hr>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.items.index') }}">Produk</a>
        <a href="{{ route('admin.categories.index') }}">Kategori</a>
        <a href="{{ route('admin.tags.index') }}">Tag</a>
        <a href="{{ route('admin.contacts.index') }}">Pesan</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn secondary" style="margin-top: 20px">
                Keluar
            </button>
        </form>
    </aside>

    <main class="main">
        <div style="display: flex; justify-content: space-between; align-items: center">
            <div>
                <div class="eyebrow">Panel administrator</div>
                <h1>@yield('heading', 'Dashboard')</h1>
            </div>

            <a href="{{ route('home') }}">Lihat website ↗</a>
        </div>

        @if(session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        @yield('content')
    </main>
</div>
@endsection
