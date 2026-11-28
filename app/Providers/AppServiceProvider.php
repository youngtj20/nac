<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Programme;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {
            $unread = 0;

            try {
                if (Schema::hasTable('contact_messages')) {
                    $unread = ContactMessage::where('is_read', false)->count();
                }
            } catch (\Throwable $e) {
                $unread = 0;
            }

            $view->with('unreadMessages', $unread);
        });

        View::composer('*', function ($view) {
            static $shared = null;

            if ($shared === null) {
                $shared = [
                    'navPages' => collect(),
                    'footerPages' => collect(),
                    'navProgrammes' => collect(),
                ];

                try {
                    if (Schema::hasTable('pages')) {
                        $shared['navPages'] = Page::published()->inNav()->orderBy('nav_order')->get();
                        $shared['footerPages'] = Page::published()->where('show_in_footer', true)->orderBy('nav_order')->get();
                    }

                    if (Schema::hasTable('programmes')) {
                        $shared['navProgrammes'] = Programme::active()->get();
                    }
                } catch (\Throwable $e) {
                    // The database may not be available during installation.
                }
            }

            $view->with($shared);
            $view->with('site', settings());
        });
    }
}
