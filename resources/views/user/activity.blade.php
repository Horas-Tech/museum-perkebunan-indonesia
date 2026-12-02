@extends('layouts.user')
@section('title', 'Kegiatan - Museum Perkebunan Indonesia')

@section('content')
@php
    $actMetaListBase = 'activity-meta-list list-none mt-[2px] mx-0 mb-0 flex flex-wrap gap-y-[6px] gap-x-[14px] max-768:gap-y-[4px] max-768:gap-x-[10px] text-[0.875rem]/[1.25rem] max-768:text-[0.75rem]/[1.3] max-480:text-[0.7rem]/[1.25] text-text-muted [&>li]:inline-flex [&>li]:items-center [&>li]:gap-[6px] max-768:[&>li]:gap-[4px] [&_i]:text-primary [&_i]:text-[0.85em] [&_i]:w-[14px] max-768:[&_i]:w-[12px] [&_i]:text-center [&_i]:shrink-0';
@endphp
@include('partials.user.page-header', [
    'title' => 'Kegiatan Museum',
    'current' => 'Kegiatan',
    'description' => 'Temukan pameran tetap, lokakarya edukatif, dan acara khusus yang diselenggarakan di Museum Perkebunan Indonesia.',
])

<section class="m-section m-section--tight-top activities-section">
    @include('partials.user.activity-list')
</section>

{{-- Accessible Activity Detail Modal --}}
<div id="readMoreModal" class="activity-modal fixed inset-0 z-[2000] bg-[rgba(17,24,39,0.6)] flex items-center justify-center p-[16px] max-480:p-[12px] [&[hidden]]:hidden" role="dialog" aria-modal="true" aria-labelledby="modalTitle" hidden>
    <div class="activity-modal__dialog w-full max-w-[600px] max-h-[90vh] overflow-y-auto bg-surface rounded-[16px] border border-border [box-shadow:var(--shadow-hover)] flex flex-col">
        <div class="activity-modal__header flex items-start justify-between gap-[16px] max-768:gap-[10px] p-[24px] max-768:p-[16px] max-480:p-[14px] border-b border-b-border">
            <div>
                <div class="activity-modal__badges flex flex-wrap gap-[8px] max-768:gap-[5px] mb-[8px] max-768:mb-[6px]" id="modalBadges"></div>
                <h2 class="activity-modal__title font-heading text-[1.5rem]/[1.3] max-768:text-[1.15rem]/[1.3] max-480:text-[1.05rem] text-text m-0" id="modalTitle"></h2>
            </div>
            <button type="button" class="activity-modal__close close w-[40px] h-[40px] max-768:w-[34px] max-768:h-[34px] rounded-[8px] border border-border bg-bg text-text inline-flex items-center justify-center cursor-pointer shrink-0 hover:bg-primary-soft hover:text-primary-dark" aria-label="Tutup detail kegiatan">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="activity-modal__body p-[24px] max-768:p-[16px] max-480:p-[14px] flex flex-col gap-[24px] max-768:gap-[14px] max-480:gap-[12px]">
            <ul class="{{ $actMetaListBase }} activity-modal__meta px-[16px] py-[14px] max-768:px-[12px] max-768:py-[10px] bg-bg border border-border rounded-[12px]" id="modalMeta"></ul>
            <p class="activity-modal__desc m-0 text-text leading-[1.625rem] max-768:text-[0.85rem]/[1.55] max-480:text-[0.8rem]/[1.5] whitespace-pre-line" id="modalText"></p>
            <div class="activity-modal__features-wrap" id="modalFeaturesWrap">
                <h3 class="text-[0.875rem] max-768:text-[0.8rem] font-semibold text-primary-dark mt-0 mx-0 mb-[10px] max-768:mb-[6px]">Rangkaian &amp; Fasilitas</h3>
                <ul class="activity-modal__features list-none m-0 p-0 grid grid-cols-[repeat(2,minmax(0,1fr))] max-480:grid-cols-1 gap-y-[8px] gap-x-[16px] max-768:gap-y-[6px] max-768:gap-x-[10px] [&>li]:flex [&>li]:items-center [&>li]:gap-[8px] max-768:[&>li]:gap-[6px] [&>li]:text-[0.875rem] max-768:[&>li]:text-[0.78rem] max-480:[&>li]:text-[0.75rem] [&>li]:text-text [&_i]:text-primary [&_i]:shrink-0" id="modalFeatures"></ul>
            </div>
        </div>
        <div class="activity-modal__footer py-[16px] px-[24px] max-768:py-[12px] max-768:px-[16px] max-480:px-[14px] border-t border-t-border flex flex-wrap justify-end gap-[10px] max-768:gap-[8px]">
            <button type="button" class="m-btn m-btn--outline m-btn--sm activity-modal__dismiss">Tutup</button>
            <a href="#" id="modalWaLink" target="_blank" rel="noopener noreferrer" class="m-btn m-btn--primary m-btn--sm">
                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                <span>Daftar via WhatsApp</span>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite('resources/js/musperin-user-activity.js')
@endpush
