<?php

namespace App\Console\Commands;

use App\Models\Member;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportarMembrosCommand extends Command
{
    protected $signature = 'ibrsp:importar-membros {arquivo? : CSV UTF-8} {--aplicar : Gravar as linhas válidas} {--atualizar : Atualizar fichas já existentes} {--fotos= : Pasta de retratos identificados pelo nome} {--fonte= : Identificação do diretório original}';
    protected $description = 'Importa o diretório, inclusive pessoas sem e-mail ou com e-mail compartilhado, sem criar contas ou enviar mensagens.';

    private function normalizedName(string $name): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', ' ', Str::ascii(mb_strtolower($name))));
    }

    public function handle(): int
    {
        $path = $this->argument('arquivo') ?? storage_path('app/private/import/membros.csv');
        if (! is_file($path) || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'csv') {
            $this->error('Informe um CSV UTF-8.');
            return self::FAILURE;
        }
        $photoIndex = [];
        if ($folder = $this->option('fotos')) {
            if (! is_dir($folder)) { $this->error('Pasta de fotos não encontrada.'); return self::FAILURE; }
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($folder, \FilesystemIterator::SKIP_DOTS)) as $photo) {
                if ($photo->isLink() || ! $photo->isFile() || ! in_array(strtolower($photo->getExtension()), ['jpg','jpeg','png','webp'], true)) { continue; }
                $photoIndex[$this->normalizedName($photo->getBasename('.'.$photo->getExtension()))][] = $photo->getPathname();
            }
        }
        $handle = fopen($path, 'r');
        $sample = fgets($handle);
        if ($sample === false) { fclose($handle); $this->error('O arquivo está vazio.'); return self::FAILURE; }
        rewind($handle);
        $delimiter = substr_count($sample, ';') > substr_count($sample, ',') ? ';' : ',';
        $headers = array_map(fn ($value) => Str::ascii(mb_strtolower(trim(ltrim((string) $value, "\xEF\xBB\xBF")))), fgetcsv($handle, 0, $delimiter));
        if (! in_array('nome', $headers, true)) { fclose($handle); $this->error('O CSV precisa da coluna Nome.'); return self::FAILURE; }
        $mapping = ['nome'=>'name','e-mail'=>'email','email'=>'email','telefone'=>'telefone','aniversario'=>'aniversario','endereco'=>'endereco','profissao'=>'profissao','filhos'=>'filhos'];
        $rows = []; $invalid = 0; $seen = []; $line = 1;
        $sourceHash = hash_file('sha256', $path);
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;
            if (count($row) !== count($headers)) { $invalid++; continue; }
            $data = [];
            foreach (array_combine($headers, $row) as $header => $value) {
                if (isset($mapping[$header])) { $data[$mapping[$header]] = trim((string) $value) ?: null; }
            }
            $email = strtolower((string) ($data['email'] ?? ''));
            $normalized = $this->normalizedName((string) ($data['name'] ?? ''));
            if (! $normalized || ($email && ! filter_var($email, FILTER_VALIDATE_EMAIL)) || isset($seen[$normalized]) || collect($data)->contains(fn ($value) => mb_strlen((string) $value) > 255)) { $invalid++; continue; }
            if (config('ibrsp.demo') && $email && ! str_ends_with($email, '@ibrsp.test')) {
                fclose($handle); $this->error('Dados reais exigem ambiente sem modo demo. Nenhuma ficha foi gravada.'); return self::FAILURE;
            }
            $seen[$normalized] = true;
            $data['email'] = $email ?: null;
            $data['source_key'] = 'csv:'.hash('sha256', basename($path).'|'.$normalized);
            $data['source_label'] = $this->option('fonte') ?: basename($path);
            $data['source_data'] = ['file'=>basename($path), 'line'=>$line, 'sha256'=>$sourceHash];
            $photos = $photoIndex[$normalized] ?? [];
            if ($photos && count(array_unique(array_map('hash_file', array_fill(0, count($photos), 'sha256'), $photos))) === 1) {
                $photo = $photos[0];
                $image = @getimagesize($photo);
                $extension = match ($image[2] ?? null) { IMAGETYPE_JPEG=>'jpeg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp', default=>null };
                if ($extension) {
                    $data['foto'] = hash_file('sha256', $photo).'.'.$extension;
                    $data['source_data']['photo_file'] = basename($photo);
                    $data['source_data']['photo_sha256'] = hash_file('sha256', $photo);
                    $data['_photo_path'] = $photo;
                }
            }
            $rows[] = $data;
        }
        fclose($handle);
        $counts = ['mode'=>$this->option('aplicar') ? 'apply' : 'preview', 'valid'=>count($rows), 'invalid_or_duplicate'=>$invalid, 'new'=>0, 'existing'=>0, 'archived_skipped'=>0, 'photos_matched'=>count(array_filter($rows, fn ($row) => isset($row['_photo_path'])))];
        DB::transaction(function () use ($rows, &$counts) {
            foreach ($rows as $data) {
                $photo = $data['_photo_path'] ?? null;
                unset($data['_photo_path']);
                $member = Member::withTrashed()->where('source_key', $data['source_key'])->first();
                if ($member?->trashed()) { $counts['archived_skipped']++; continue; }
                $counts[$member ? 'existing' : 'new']++;
                if (! $this->option('aplicar') || ($member && ! $this->option('atualizar'))) { continue; }
                if ($photo && ! Storage::disk('local')->put('membros/'.$data['foto'], file_get_contents($photo))) { throw new \RuntimeException('Não foi possível guardar o retrato.'); }
                if ($member) { $member->update($data); }
                else { Member::create($data); }
            }
        });
        $this->line(json_encode($counts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        if (! $this->option('aplicar')) { $this->info('Simulação concluída. Nenhuma ficha foi alterada.'); }
        return self::SUCCESS;
    }
}
