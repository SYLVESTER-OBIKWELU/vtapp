<?php

namespace App\Providers;

use App\Models\Project;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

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
        // OAuth (Passport) for the MCP server at /mcp.
        Passport::authorizationView('mcp.authorize');
        Passport::tokensExpireIn(now()->addHours(8));
        Passport::refreshTokensExpireIn(now()->addDays(30));

        // Public site: only show "Work" sections and links when real projects exist.
        View::composer([
            'components.home.*', 'components.portfolio.*', 'livewire.news-letter',
        ], function ($view) {
            static $flags;
            $flags ??= [
                'hasHomepageWork' => rescue(fn () => Project::homepage()->active()->exists(), false, false),
                'hasPortfolioWork' => rescue(fn () => Project::portfolio()->active()->exists(), false, false),
            ];
            $view->with($flags);
        });
    }
}
