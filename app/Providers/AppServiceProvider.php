<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('viewApiDocs', function ($user) {
            return $user !== null && $user->role === 'admin';
        });

        Scramble::registerApi('v2', [
            'api_path' => 'api/v2',
            'info' => [
                'version' => '2.0.0',
                'description' => 'API MEDIAPRO v2. Contrato actualizado con paginación estructurada, indicadores y reportes.',
            ],
            'ui' => ['title' => 'MEDIAPRO API v2'],
        ])->expose(ui: '/docs/v2', document: '/docs/v2/openapi.json');

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
