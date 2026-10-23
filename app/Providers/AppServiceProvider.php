<?php

namespace App\Providers;

use Illuminate\Support\Facades\Mail;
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
        // En dev / recette : redirige TOUS les emails vers une seule adresse
        // (remplace les "$email = 'vanessa.boga@...'" codés en dur dans les contrôleurs).
        $redirection = config('sirh.emails.rediriger_vers');

        if ($redirection && ! $this->app->environment('production')) {
            Mail::alwaysTo($redirection);
        }
    }
}
