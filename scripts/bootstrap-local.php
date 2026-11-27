<?php

// Prepara somente esta cópia local. Não redefine chaves ou credenciais existentes.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$path = $root.'/.env';
if (! is_file($path)) {
    fwrite(STDERR, "Crie .env a partir de .env.example.\n");
    exit(1);
}
$original = file_get_contents($path);
$backup = $root.'/storage/app/private/backups/local-'.date('Ymd-His');
if (! is_dir($backup)) {
    mkdir($backup, 0700, true);
}
copy($path, $backup.'/.env');
if (is_file($root.'/database/database.sqlite')) {
    copy($root.'/database/database.sqlite', $backup.'/database.sqlite');
}
$defaults = [
    'APP_NAME' => '"IBRSP · Área de membros"',
    'APP_ENV' => 'local',
    'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
    'APP_DEBUG' => 'false',
    'APP_URL' => 'http://127.0.0.1:8000',
    'APP_LOCALE' => 'pt_BR',
    'APP_FALLBACK_LOCALE' => 'pt_BR',
    'APP_FAKER_LOCALE' => 'pt_BR',
    'APP_TIMEZONE' => 'America/Sao_Paulo',
    'DB_CONNECTION' => 'sqlite',
    'SESSION_DRIVER' => 'file',
    'CACHE_STORE' => 'file',
    'QUEUE_CONNECTION' => 'sync',
    'FILESYSTEM_DISK' => 'local',
    'MAIL_MAILER' => 'log',
    'IBRSP_DEMO' => in_array('--demo', $argv, true) ? 'true' : 'false',
    'IBRSP_ADMIN_EMAIL' => 'admin@ibrsp.test',
    'IBRSP_ADMIN_PASSWORD' => bin2hex(random_bytes(16)),
    'IBRSP_MEMBER_PASSWORD' => bin2hex(random_bytes(16)),
];
$added = [];
$append = "\n\n# Configuração Laravel da cópia local (preserva os acessos acima)\n";
foreach ($defaults as $name => $value) {
    if (! preg_match('/^'.preg_quote($name, '/').'=/m', $original)) {
        $append .= $name.'='.$value."\n";
        $added[] = $name;
    }
}
if ($added) {
    file_put_contents($path, $original.$append, LOCK_EX);
}
if (! is_file($root.'/database/database.sqlite')) {
    touch($root.'/database/database.sqlite');
}
echo 'Configuração preservada; variáveis adicionadas: '.implode(', ', $added)."\n";
echo "Backup privado criado. Nenhuma credencial foi exibida.\n";
