<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\Claim;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $navDonationCount = Book::where('user_id', Auth::id())->count();
                $navClaimCount = Claim::whereHas('book', function ($q) {
                    $q->where('user_id', Auth::id());
                })->where('status', 'Menunggu')->count();
            } else {
                $navDonationCount = 0;
                $navClaimCount = 0;
            }

            $view->with([
                'navDonationCount' => $navDonationCount,
                'navClaimCount' => $navClaimCount,
            ]);
        });
    }
}