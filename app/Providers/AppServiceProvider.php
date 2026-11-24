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
        foreach ([
            Collection::class,
            News::class,
            Activity::class,
            User::class,
            Carousel::class,
            OrgMember::class,
            ProfileHistory::class,
            ProfileHistoryImage::class,
            ProfileVisionMission::class,
            ProfileLocation::class,
            ProfileAchievement::class,
            ProfilePartner::class,
        ] as $observedModel) {
            $observedModel::observe(AuditObserver::class);
        }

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
            $locationData = Cache::remember('public:locations', now()->addHour(), fn () =>
                ProfileLocation::query()
                    ->select('id', 'name', 'address', 'operating_hours', 'phone')
                    ->get()
                    ->map(fn (ProfileLocation $loc) => $loc->toArray())
                    ->all()
            );

            $view->with('carousels', collect($carouselData)->map(fn (array $carousel) => (object) $carousel));
            $view->with('publicLocations', collect($locationData)->map(fn (array $loc) => (object) $loc));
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
            $model::saved(function () {
                Cache::forget('public:profile');
                Cache::forget('public:locations');
            });
            $model::deleted(function () {
                Cache::forget('public:profile');
                Cache::forget('public:locations');
            });
        }
    }
}
