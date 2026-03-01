<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use PDO;
use App\Repositories\IIncidentRepository;
use App\Repositories\PdoIncidentRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Configuration PDO
        $this->app->singleton(PDO::class, function () {
            return new PDO(
                "mysql:host=127.0.0.1;dbname=incidents_db;charset=utf8mb4",
                'root',
                '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
                ]
            );
        });

        // Injection du Repository
        $this->app->bind(IIncidentRepository::class, PdoIncidentRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
