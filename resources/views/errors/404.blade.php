@extends('layouts.user')
@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<main style="display:flex;align-items:center;justify-content:center;min-height:60vh;padding:2rem;">
    <div style="text-align:center;max-width:500px;">
        <h1 style="font-size:5rem;color:#4a7c59;margin:0;">404</h1>
        <h2 style="color:#333;margin:0.5rem 0;">Halaman Tidak Ditemukan</h2>
        <p style="color:#666;margin:1rem 0;">Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
        <a href="{{ url('/') }}" style="display:inline-block;padding:12px 32px;background:#4a7c59;color:#fff;border-radius:8px;text-decoration:none;font-weight:600;margin-top:1rem;">
            <i class="fas fa-home"></i> Kembali ke Beranda
        </a>
    </div>
</main>
@endsection
