<?php

// Pacote de demonstração: aplicação fora de public_html, sem os acessos pessoais de .env.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$options = getopt('', ['url:', 'finalize:']);
$releaseRoot = $root.'/storage/app/private/releases';
if (! is_dir($releaseRoot)) { mkdir($releaseRoot, 0700, true); }

if (isset($options['finalize'])) {
    $stage = realpath($options['finalize']);
    $allowed = realpath($releaseRoot).DIRECTORY_SEPARATOR;
    if (! $stage || ! str_starts_with($stage, $allowed) || ! is_file($stage.'/ibrsp-app/.env')) {
        throw new RuntimeException('Diretório de pacote inválido.');
    }
    $zipPath = $stage.'.zip';
    if (is_file($zipPath)) { throw new RuntimeException('O pacote já existe. Preserve-o e prepare uma nova versão.'); }
    $zip = new ZipArchive;
    $zip->open($zipPath, ZipArchive::CREATE);
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($stage, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
    $count = 0;
    foreach ($iterator as $file) {
        if ($file->isLink()) { continue; }
        $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($stage) + 1));
        if ($file->isDir()) { $zip->addEmptyDir($relative); continue; }
        if ($relative === 'access-demo.json') { continue; }
        if (str_starts_with($relative, 'ibrsp-app/storage/') && basename($relative) !== '.gitignore') { continue; }
        if (str_starts_with($relative, 'ibrsp-app/bootstrap/cache/') && ! in_array(basename($relative), ['packages.php', 'services.php', '.gitignore'], true)) { continue; }
        $zip->addFile($file->getPathname(), $relative);
        $count++;
    }
    $zip->close();
    file_put_contents($zipPath.'.sha256', hash_file('sha256', $zipPath).'  '.basename($zipPath)."\n");
    echo json_encode(['archive'=>$zipPath, 'files'=>$count, 'bytes'=>filesize($zipPath), 'sha256'=>hash_file('sha256',$zipPath)], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL;
    exit;
}

$url = $options['url'] ?? '';
if (! filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https') {
    throw new RuntimeException('Informe --url=https://dominio-temporario.');
}
$sourceDb = new PDO('sqlite:'.$root.'/database/database.sqlite');
if ((int) $sourceDb->query("SELECT count(*) FROM users WHERE email NOT LIKE '%@ibrsp.test'")->fetchColumn() > 0) {
    throw new RuntimeException('Este empacotador de demonstração não inclui pessoas reais.');
}
$stage = $releaseRoot.'/ibrsp-demo-'.date('Ymd-His');
mkdir($stage, 0700, true);
function copyReleaseTree(string $from, string $to, array $excluded = []): void {
    if (! is_dir($to)) { mkdir($to, 0755, true); }
    foreach (new FilesystemIterator($from, FilesystemIterator::SKIP_DOTS) as $item) {
        if ($item->isLink() || in_array($item->getFilename(), $excluded, true)) { continue; }
        $target = $to.'/'.$item->getFilename();
        if ($item->isDir()) { copyReleaseTree($item->getPathname(), $target, $excluded); }
        else { copy($item->getPathname(), $target); }
    }
}
$app = $stage.'/ibrsp-app';
mkdir($app, 0755, true);
foreach (['app','config','lang','resources','routes','vendor'] as $directory) {
    copyReleaseTree($root.'/'.$directory, $app.'/'.$directory);
}
copyReleaseTree($root.'/bootstrap', $app.'/bootstrap', ['cache']);
mkdir($app.'/bootstrap/cache', 0755, true);
foreach (['migrations','seeders','factories'] as $directory) { copyReleaseTree($root.'/database/'.$directory, $app.'/database/'.$directory); }
foreach (['artisan','composer.json','composer.lock','.env.production.example'] as $file) { copy($root.'/'.$file, $app.'/'.$file); }
foreach (['app/private','framework/cache/data','framework/sessions','framework/views','logs'] as $directory) { mkdir($app.'/storage/'.$directory, 0755, true); }
copyReleaseTree($root.'/public', $stage.'/public_html', ['storage','hot']);
$publicIndex = file_get_contents($root.'/public/index.php');
$publicIndex = str_replace("__DIR__.'/../", "__DIR__.'/../ibrsp-app/", $publicIndex);
file_put_contents($stage.'/public_html/index.php', $publicIndex);
file_put_contents($app.'/.htaccess', "Require all denied\n");

// VACUUM gera um snapshot consistente, sem sessões HTTP (usamos o driver file).
$dbPath = $app.'/database/database.sqlite';
$sourceDb->exec('VACUUM INTO '.$sourceDb->quote($dbPath));
$demoDb = new PDO('sqlite:'.$dbPath);
$adminPassword = bin2hex(random_bytes(16));
$memberPassword = bin2hex(random_bytes(16));
$statement = $demoDb->prepare('UPDATE users SET password = ?, remember_token = NULL WHERE email = ?');
$statement->execute([password_hash($adminPassword, PASSWORD_BCRYPT), 'admin@ibrsp.test']);
$demoDb->prepare("UPDATE users SET password = ?, remember_token = NULL WHERE email <> 'admin@ibrsp.test'")->execute([password_hash($memberPassword, PASSWORD_BCRYPT)]);
foreach (['sessions','password_reset_tokens','cache','cache_locks','jobs','job_batches','failed_jobs'] as $table) { $demoDb->exec('DELETE FROM '.$table); }
$env = [
    'APP_NAME'=>'"IBRSP · Área de membros"', 'APP_ENV'=>'production', 'APP_KEY'=>'base64:'.base64_encode(random_bytes(32)),
    'APP_DEBUG'=>'false','APP_URL'=>rtrim($url,'/'), 'APP_LOCALE'=>'pt_BR','APP_FALLBACK_LOCALE'=>'pt_BR','APP_TIMEZONE'=>'America/Sao_Paulo',
    'DB_CONNECTION'=>'sqlite','SESSION_DRIVER'=>'file','SESSION_SECURE_COOKIE'=>'true','SESSION_HTTP_ONLY'=>'true','SESSION_SAME_SITE'=>'lax',
    'CACHE_STORE'=>'file','QUEUE_CONNECTION'=>'sync','FILESYSTEM_DISK'=>'local','MAIL_MAILER'=>'log',
    'IBRSP_DEMO'=>'true','IBRSP_PUBLIC_PATH'=>'../public_html','IBRSP_ADMIN_EMAIL'=>'admin@ibrsp.test',
    'IBRSP_ADMIN_PASSWORD'=>$adminPassword,'IBRSP_MEMBER_PASSWORD'=>$memberPassword,
];
file_put_contents($app.'/.env', implode("\n", array_map(fn ($key,$value) => $key.'='.$value, array_keys($env), $env))."\n");
file_put_contents($stage.'/access-demo.json', json_encode(['url'=>$url,'admin'=>'admin@ibrsp.test','admin_password'=>$adminPassword,'member'=>'membro1@ibrsp.test','member_password'=>$memberPassword], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo json_encode(['stage'=>$stage,'application'=>$app,'next'=>'Install production dependencies in application, then use --finalize=stage. Access credentials remain in private access-demo.json.'],JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL;
