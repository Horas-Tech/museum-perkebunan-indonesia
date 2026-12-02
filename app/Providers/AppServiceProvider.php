<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\Carousel;
use App\Models\Collection;
use App\Models\News;
use App\Models\NewsTag;
use App\Models\OrgMember;
use App\Models\ProfileAchievement;
use App\Models\ProfileHistory;
use App\Models\ProfileHistoryImage;
use App\Models\ProfileLocation;
use App\Models\ProfilePartner;
use App\Models\ProfileVisionMission;
use App\Models\User;
use App\Models\Tag;
use App\Models\CollectionCategory;
use App\Observers\AuditObserver;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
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
        // Trust the reverse proxy / CDN in front of the app (when configured) so
        // HTTPS detection, generated URLs, and client IPs (login rate limiting)
        // reflect the real request instead of the proxy hop.
        $trustedProxies = config('app.trusted_proxies');
        if (is_string($trustedProxies) && trim($trustedProxies) !== '') {
            $trustedProxies = trim($trustedProxies);
            TrustProxies::at($trustedProxies === '*' ? '*' : array_values(array_filter(array_map('trim', explode(',', $trustedProxies)))));
        }

        // Substring search with `%` and `_` treated literally. `!` is used as the
        // escape character because it behaves identically on MySQL and SQLite.
        $whereContains = function (string $column, ?string $term, string $boolean = 'and') {
            /** @var QueryBuilder $this */
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], (string) $term);

            return $this->whereRaw($this->getGrammar()->wrap($column) . " LIKE ? ESCAPE '!'", ['%' . $escaped . '%'], $boolean);
        };
        QueryBuilder::macro('whereContains', $whereContains);
        QueryBuilder::macro('orWhereContains', function (string $column, ?string $term) {
            /** @var QueryBuilder $this */
            return $this->whereContains($column, $term, 'or');
        });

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
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->limit(3)
                    ->get()
                    ->map(fn (Carousel $carousel) => $carousel->toArray())
                    ->all()
            );
            $locationData = Cache::remember('public:locations', now()->addHour(), fn () =>
                ProfileLocation::query()
                    ->select('id', 'name', 'address', 'operating_hours', 'phone', 'building_photo')
                    ->get()
                    ->map(fn (ProfileLocation $loc) => $loc->toArray())
                    ->all()
            );

            $view->with('carousels', collect($carouselData)->map(fn (array $carousel) => (object) $carousel));
            $view->with('publicLocations', collect($locationData)->map(fn (array $loc) => (object) $loc));
        });

        // Public cache entries are invalidated immediately when an administrator
        // changes their source data, so visitors never receive stale content.
        Carousel::saved(fn () => Cache::forget('public:carousels'));
        Carousel::deleted(fn () => Cache::forget('public:carousels'));
        CollectionCategory::saved(fn () => Cache::forget('public:collection-categories'));
        CollectionCategory::deleted(fn () => Cache::forget('public:collection-categories'));
        // The public filter only lists categories that contain collections.
        Collection::saved(fn () => Cache::forget('public:collection-categories'));
        Collection::deleted(fn () => Cache::forget('public:collection-categories'));

        $forgetNewsTags = fn () => DB::afterCommit(fn () => Cache::forget(Tag::PUBLIC_FILTER_CACHE_KEY));
        Tag::saved($forgetNewsTags);
        Tag::deleted($forgetNewsTags);
        NewsTag::saved($forgetNewsTags);
        NewsTag::deleted($forgetNewsTags);
        News::deleted($forgetNewsTags);
        News::restored($forgetNewsTags);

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
