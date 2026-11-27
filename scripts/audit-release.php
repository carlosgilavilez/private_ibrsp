<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/vendor/autoload.php';
$root = dirname(__DIR__);
$realReview = in_array('--real-review', $argv, true);
$realArchive = realpath($argv[1] ?? '');
$allowed = realpath($root.'/storage/app/private/releases').DIRECTORY_SEPARATOR;
if (! $realArchive || ! str_starts_with($realArchive, $allowed)) { throw new RuntimeException('Pacote fora do diretório de releases.'); }
$env = Dotenv\Dotenv::parse(file_get_contents($root.'/.env'));
$credentials = [];
// Materiais reais podem conter contatos institucionais públicos; senhas continuam proibidas.
$credentialKeys = $realReview ? ['PASSWORD_HOSTINGER','PASSWORD_CARLOGIL','PALMA_ADMIN_PASSWORD'] : ['USER_HOSTINGER','PASSWORD_HOSTINGER','USER_CARLOSGIL','PASSWORD_CARLOGIL','PALMA_ADMIN_USERNAME','PALMA_ADMIN_PASSWORD'];
foreach ($credentialKeys as $key) {
    if (strlen($env[$key] ?? '') >= 6) { $credentials[$key] = $env[$key]; }
}
$zip = new ZipArchive;
if ($zip->open($realArchive) !== true) { throw new RuntimeException('ZIP inválido.'); }
$matches = [];
$forbidden = [];
$environments = [];
for ($i = 0; $i < $zip->numFiles; $i++) {
    $name = $zip->getNameIndex($i);
    if (str_ends_with($name, '/')) { continue; }
    if (preg_match('~project-archive|project-context|backups/|access-demo|storage/(logs|framework/sessions)/[^/]+~', $name)) { $forbidden[] = $name; }
    if (str_starts_with($name, 'public_html/') && preg_match('~\.env|\.sqlite|composer\.(json|lock)|vendor/~', $name)) { $forbidden[] = $name; }
    if (str_starts_with($name, 'ibrsp-app/storage/app/private/') && ! str_starts_with($name, 'ibrsp-app/storage/app/private/materiais/')) { $forbidden[] = $name; }
    if (basename($name) === '.env') { $environments[] = $name; }
    $content = $zip->getFromIndex($i);
    foreach ($credentials as $key => $value) {
        if (str_contains($content, $value)) { $matches[] = ['file'=>$name, 'credential_name'=>$key]; }
    }
}
$releaseEnv = Dotenv\Dotenv::parse($zip->getFromName('ibrsp-app/.env'));
$databaseBytes = $zip->getFromName('ibrsp-app/database/database.sqlite');
$stage = substr($realArchive, 0, -4);
$databasePath = $stage.'/ibrsp-app/database/database.sqlite';
if ($databaseBytes === false || ! hash_equals(hash('sha256', $databaseBytes), hash_file('sha256', $databasePath))) { throw new RuntimeException('O banco do pacote difere da cópia auditável.'); }
$database = new PDO('sqlite:'.$databasePath);
$counts = [
    'users'=>(int) $database->query('SELECT count(*) FROM users')->fetchColumn(),
    'users_outside_demo_domain'=>(int) $database->query("SELECT count(*) FROM users WHERE email NOT LIKE '%@ibrsp.test'")->fetchColumn(),
    'member_photos'=>(int) $database->query('SELECT count(*) FROM users WHERE foto IS NOT NULL')->fetchColumn(),
];
$modeValid = $realReview ? (($releaseEnv['IBRSP_DEMO'] ?? '') === 'false' && ($releaseEnv['IBRSP_REVIEW'] ?? '') === 'true') : (($releaseEnv['IBRSP_DEMO'] ?? '') === 'true');
$valid = ! $matches && ! $forbidden && $counts['users_outside_demo_domain'] === 0 && $counts['member_photos'] === 0 && $modeValid && ($releaseEnv['APP_DEBUG'] ?? '') === 'false' && $environments === ['ibrsp-app/.env'];
$report = ['passed'=>$valid,'data_mode'=>$realReview ? 'real-content-with-review-accounts' : 'synthetic-demo','sha256'=>hash_file('sha256',$realArchive),'bytes'=>filesize($realArchive),'scanned_credential_names'=>array_keys($credentials),'personal_credential_matches'=>$matches,'forbidden_files'=>$forbidden,'environment_files'=>$environments,'database_summary'=>$counts];
file_put_contents($stage.'/audit-release.json', json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n");
echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL;
exit($valid ? 0 : 1);
