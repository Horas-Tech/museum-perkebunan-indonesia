@extends('layouts.user')
@section('title', 'Museum Perkebunan Indonesia')
@section('content')
<div style="text-align:center;padding:60px 20px;">
    <h1>Selamat Datang</h1>
    <p>Menghubungkan Masa Lalu dan Masa Depan</p>
    <a href="{{ route('home') }}" style="display:inline-block;margin-top:20px;padding:10px 30px;background:#0d6efd;color:#fff;border-radius:8px;text-decoration:none;">Masuk ke Beranda</a>
</div>
@endsection
