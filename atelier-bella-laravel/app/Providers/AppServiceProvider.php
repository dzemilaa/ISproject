<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Connectors\PostgresConnector;
use Illuminate\Support\Facades\DB;
use PDO;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Override PostgreSQL konekcije da ubaci endpoint za Neon
        $this->app->bind('db.connector.pgsql', function () {
            return new class extends PostgresConnector {
                public function connect(array $config): PDO
                {
                    $dsn = sprintf(
                        'pgsql:host=%s;port=%s;dbname=%s;options=endpoint=ep-late-pond-al2tqb15;sslmode=require',
                        $config['host'],
                        $config['port'],
                        $config['database']
                    );

                    return $this->createConnection(
                        $dsn,
                        $config,
                        $this->getOptions($config)
                    );
                }
            };
        });
    }
}