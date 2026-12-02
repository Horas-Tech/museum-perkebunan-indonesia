@extends('layouts.user')
@section('title', 'Berita - Museum Perkebunan Indonesia')

@section('content')
@include('partials.user.page-header', [
    'title' => 'Berita & Artikel',
    'current' => 'Berita',
    'description' => 'Ikuti kabar terbaru, pelestarian koleksi, dan artikel sejarah perkebunan dari Museum Perkebunan Indonesia.',
])

<section class="m-section m-section--tight-top">
    @include('partials.user.news-list')
</section>
@endsection
