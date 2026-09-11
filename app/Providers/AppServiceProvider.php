<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\Carousel;
use App\Models\Collection;
use App\Models\News;
use App\Models\OrgMember;
use App\Models\ProfileAchievement;
use App\Models\ProfileHistory;
use App\Models\ProfileHistoryImage;
use App\Models\ProfileLocation;
use App\Models\ProfilePartner;
use App\Models\ProfileVisionMission;
use App\Models\User;
use App\Models\CollectionCategory;
use App\Observers\AuditObserver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register audit observers
        Collection::observe(AuditObserver::class);
        News::observe(AuditObserver::class);
        Activity::observe(AuditObserver::class);
        User::observe(AuditObserver::class);
        Carousel::observe(AuditObserver::class);
        OrgMember::observe(AuditObserver::class);

        // The child view renders before the layout. Composing only user pages
        // avoids executing this query twice for every public request.
        View::composer(['user.home', 'user.collection', 'user.collection-detail', 'user.news', 'user.news-detail', 'user.activity', 'user.profile'], function ($view) {
            $carouselData = Cache::remember('public:carousels', now()->addHour(), fn () =>
                Carousel::query()
                    ->select('id', 'image', 'sort_order', 'is_active')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->limit(3)
                    ->get()
                    ->map(fn (Carousel $carousel) => $carousel->toArray())
                    ->all()
            );
            $view->with('carousels', collect($carouselData)->map(fn (array $carousel) => (object) $carousel));
        });

        // Public cache entries are invalidated immediately when an administrator
        // changes their source data, so visitors never receive stale content.
        foreach ([Collection::class, Activity::class, News::class] as $model) {
            $model::saved(fn () => Cache::forget('public:home:latest'));
            $model::deleted(fn () => Cache::forget('public:home:latest'));
            $model::restored(fn () => Cache::forget('public:home:latest'));
        }

        Carousel::saved(fn () => Cache::forget('public:carousels'));
        Carousel::deleted(fn () => Cache::forget('public:carousels'));
        CollectionCategory::saved(fn () => Cache::forget('public:collection-categories'));
        CollectionCategory::deleted(fn () => Cache::forget('public:collection-categories'));

        foreach ([
            ProfileHistory::class,
            ProfileHistoryImage::class,
            ProfileVisionMission::class,
            OrgMember::class,
            ProfileLocation::class,
            ProfileAchievement::class,
            ProfilePartner::class,
        ] as $model) {
            $model::saved(fn () => Cache::forget('public:profile'));
            $model::deleted(fn () => Cache::forget('public:profile'));
        }
    }
}
