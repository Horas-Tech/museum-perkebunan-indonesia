<section class="m-page-header bg-primary-soft border-b border-b-border py-[40px] max-768:py-[22px] max-480:py-[18px]" aria-label="Header halaman">
    <div class="m-container">
        <nav aria-label="Breadcrumb">
            <ol class="m-breadcrumb flex flex-wrap items-center gap-[8px] mt-0 mb-[12px] max-768:gap-[6px] max-768:mb-[6px] p-0 list-none text-[0.875rem]/[1.25rem] max-768:text-[0.75rem]/[1.2] text-text-muted">
                <li><a href="{{ route('home') }}" class="text-primary-dark font-medium hover:underline hover:text-primary-dark">Beranda</a></li>
                @if(!empty($parents))
                    @foreach($parents as $parent)
                        <li class="m-breadcrumb__sep text-[0.7rem] text-text-muted" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                        <li><a href="{{ $parent['url'] }}" class="text-primary-dark font-medium hover:underline hover:text-primary-dark">{{ $parent['label'] }}</a></li>
                    @endforeach
                @endif
                <li class="m-breadcrumb__sep text-[0.7rem] text-text-muted" aria-hidden="true"><i class="fas fa-chevron-right"></i></li>
                <li class="m-breadcrumb__current text-text font-medium" aria-current="page">{{ $current ?? $title }}</li>
            </ol>
        </nav>
        <h1 class="m-page-header__title m-0 text-primary-dark">{{ $title }}</h1>
        @if(!empty($description))
            <p class="m-page-header__desc mt-[10px] max-768:mt-[6px] mb-0 text-text-muted text-[1rem]/[1.625rem] max-768:text-[0.85rem]/[1.5] max-480:text-[0.8rem]/[1.45] max-w-[68ch]">{{ $description }}</p>
        @endif
    </div>
</section>
