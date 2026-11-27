<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DiagnoseProject extends Command
{
    protected $signature = 'ibrsp:diagnostico';
    protected $description = 'Verifica o ambiente e as tabelas sem exibir credenciais ou dados pessoais.';

    public function handle(): int
    {
        $checks = [
            'version' => config('ibrsp.version'), 'php' => PHP_VERSION,
            'environment' => app()->environment(), 'demo' => config('ibrsp.demo'),
            'locale' => app()->getLocale(), 'timezone' => config('app.timezone'),
            'app_key_present' => (bool) config('app.key'),
            'debug' => config('app.debug'),
            'database_driver' => config('database.default'),
            'build_present' => is_file(public_path('build/manifest.json')),
            'public_storage_link_present' => is_link(public_path('storage')),
        ];
        foreach (['pdo', 'pdo_sqlite', 'pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'zip'] as $extension) {
            $checks['extension_'.$extension] = extension_loaded($extension);
        }
        try {
            DB::connection()->getPdo();
            $checks['database_connected'] = true;
            foreach (['users', 'roles', 'files', 'announcements', 'prayer_requests', 'prayer_supports'] as $table) {
                $checks['table_'.$table] = Schema::hasTable($table);
            }
        } catch (\Throwable) {
            $checks['database_connected'] = false;
        }
        $this->line(json_encode($checks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $checks['app_key_present'] && $checks['database_connected'] && $checks['build_present'] ? self::SUCCESS : self::FAILURE;
    }
}
