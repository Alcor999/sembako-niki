<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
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
        $this->useLegacySchemaGrammar();
    }

    /**
     * Gunakan schema grammar yang kompatibel dengan MySQL/MariaDB lama
     * (tanpa kolom generation_expression di INFORMATION_SCHEMA).
     */
    protected function useLegacySchemaGrammar(): void
    {
        $driver = config('database.default');
        $connection = DB::connection();

        if ($driver === 'mysql') {
            $connection->setSchemaGrammar(new \App\Database\Schema\Grammars\MySqlGrammar($connection));
        }
        if ($driver === 'mariadb') {
            $connection->setSchemaGrammar(new \App\Database\Schema\Grammars\MariaDbGrammar($connection));
        }
    }
}
