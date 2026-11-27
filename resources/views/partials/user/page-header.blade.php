<section class="m-page-header" aria-label="Header halaman">
    <div class="m-container">
        <nav aria-label="Breadcrumb">
            <ol class="m-breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                @if(!empty($parents))
                    @foreach($parents as $parent)
                        <li class="m-breadcrumb__sep" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                        <li><a href="{{ $parent['url'] }}">{{ $parent['label'] }}</a></li>
                    @endforeach
                @endif
                <li class="m-breadcrumb__sep" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                <li class="m-breadcrumb__current" aria-current="page">{{ $current ?? $title }}</li>
            </ol>
        </nav>
        <h1 class="m-page-header__title">{{ $title }}</h1>
        @if(!empty($description))
            <p class="m-page-header__desc">{{ $description }}</p>
        @endif
    </div>
</section>
