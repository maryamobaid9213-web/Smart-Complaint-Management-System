<?php

namespace App\Providers;

use App\Contracts\ComplaintServiceInterface;
use App\Models\Notification;
use App\Services\ComplaintService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Bind the interface to the implementation with decorator
        $this->app->bind(ComplaintServiceInterface::class, function ($app) {
            return new ComplaintService();
        });
        
        // Register the ComplaintService as a singleton
        $this->app->singleton(ComplaintService::class, function ($app) {
            return new ComplaintService();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('partials.sidebar-nav', function ($view) {
            $unreadCount = 0;
            $studentUnreadCount = 0;
            $staffUnreadCount = 0;
            if (auth()->check() && auth()->user()->isAdmin()) {
                $unreadCount = Notification::whereNull('student_id')
                    ->whereNull('user_id')
                    ->where('is_read', false)
                    ->count();
            }
            if (auth()->check() && auth()->user()->isStudent()) {
                $studentId = (string) (auth()->user()->student_id ?? '');
                if ($studentId !== '') {
                    $studentUnreadCount = Notification::where('student_id', $studentId)
                        ->where('is_read', false)
                        ->count();
                }
            }
            if (auth()->check() && auth()->user()->isStaff()) {
                $staffUnreadCount = Notification::where('user_id', auth()->id())
                    ->where('is_read', false)
                    ->count();
            }
            $view->with('unreadCount', $unreadCount);
            $view->with('studentUnreadCount', $studentUnreadCount);
            $view->with('staffUnreadCount', $staffUnreadCount);
        });
    }
}
