@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="hero">
    <h2>Selamat Datang di Perpustakaan Kita 📚</h2>

    <p>
        Temukan berbagai macam buku yang tersedia
        di perpustakaan kami.
    </p>

    <a href="{{ route('buku.index') }}" class="btn">
        Lihat Daftar Buku
    </a>
</div>

<div class="info-box">
    <h3>Tentang Perpustakaan</h3>

    <p>
        Website ini merupakan sistem informasi perpustakaan
        sederhana yang dibuat menggunakan Laravel 13,
        MVC, dan Blade Template.
    </p>
</div>

@endsection