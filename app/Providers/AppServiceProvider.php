<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\Carousel;
use App\Models\Collection;
use App\Models\News;
use App\Models\OrgMember;
use App\Models\User;
use App\Observers\AuditObserver;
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

        // View Composer: share carousels with all user-facing views
        View::composer(['layouts.user', 'user.home', 'user.collection', 'user.collection-detail', 'user.news', 'user.news-detail', 'user.activity', 'user.profile'], function ($view) {
            $carousels = Carousel::where('is_active', true)
                ->orderBy('sort_order')
                ->limit(3)
                ->get();
            $view->with('carousels', $carousels);
        });
    }
}
