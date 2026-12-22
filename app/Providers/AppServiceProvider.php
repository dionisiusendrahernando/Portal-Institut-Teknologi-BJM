<?php

namespace App\Providers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\User;
use App\Policies\AdminOnlyPolicy;
use App\Policies\PostPolicy;
use App\Policies\PublicationPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Publication::class, PublicationPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        foreach ([StudyProgram::class, Page::class, Facility::class, HeroSlide::class, SiteLink::class, Researcher::class] as $model) {
            Gate::policy($model, AdminOnlyPolicy::class);
        }

        View::composer('components.footer', function ($view) {
            $view->with('siteLinks', SiteLink::query()->where('is_active', true)->orderBy('sort_order')->get());
        });

        RateLimiter::for('login', function (Request $request) {
            $email = Str::transliterate(Str::lower((string) $request->input('email')));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });
    }
}
