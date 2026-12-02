@extends('layouts.user')
@section('title', 'Koleksi - Museum Perkebunan Indonesia')

@section('content')
@include('partials.user.page-header', [
    'title' => 'Koleksi Museum',
    'current' => 'Koleksi',
    'description' => 'Jelajahi artefak, peralatan bersejarah, dan dokumen warisan perkebunan Indonesia yang terhimpun di Musperin.',
])

<section class="m-section m-section--tight-top">
    @include('partials.user.collection-list')
</section>
@endsection
