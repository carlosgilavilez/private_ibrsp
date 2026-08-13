<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class ImportarMembrosCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ibrsp:importar-membros';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importa membros e suas fotos a partir do arquivo storage/app/membros.csv.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $csvPath = storage_path('app/membros.csv');

        if (! is_file($csvPath)) {
            $this->error('Arquivo CSV não encontrado em storage/app/membros.csv.');

            return self::FAILURE;
        }

        $handle = fopen($csvPath, 'r');

        if ($handle === false) {
            $this->error('Não foi possível abrir o arquivo CSV.');

            return self::FAILURE;
        }

        $firstLine = fgets($handle);

        if ($firstLine === false) {
            fclose($handle);
            $this->error('O arquivo CSV está vazio.');

            return self::FAILURE;
        }

        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        $headers = $this->normalizeHeaders(str_getcsv($this->toUtf8($firstLine), $delimiter));
        $requiredHeaders = ['nome', 'aniversario', 'telefone', 'e-mail', 'endereco', 'profissao', 'filhos'];
        $missingHeaders = array_diff($requiredHeaders, $headers);

        if ($missingHeaders !== []) {
            fclose($handle);
            $this->error('Colunas obrigatórias ausentes: '.implode(', ', $missingHeaders).'.');

            return self::FAILURE;
        }

        $photos = $this->photoIndex();
        $memberRole = Role::findOrCreate('Membro', 'web');
        $imported = 0;
        $skipped = 0;
        $line = 1;
        $indice = 0;

        while (($values = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;

            $values = array_map([$this, 'toUtf8'], $values);

            if ($this->isEmptyRow($values)) {
                continue;
            }

            $indice++;

            $row = array_combine($headers, array_pad(array_slice($values, 0, count($headers)), count($headers), null));
            $name = trim((string) ($row['nome'] ?? ''));
            $email = mb_strtolower(trim((string) ($row['e-mail'] ?? '')));

            if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                $this->warn("Linha {$line} ignorada: nome ou e-mail inválido.");

                continue;
            }

            $user = User::firstOrNew(['email' => $email]);
            $user->fill([
                'name' => $name,
                'telefone' => $this->nullableValue($row['telefone'] ?? null),
                'aniversario' => $this->parseBirthday($row['aniversario'] ?? null),
                'endereco' => $this->nullableValue($row['endereco'] ?? null),
                'foto' => $this->resolveSequentialPhoto($indice, $photos),
            ]);

            if (! $user->exists) {
                $user->password = Hash::make(Str::random(40));
            }

            $user->save();

            if (! $user->hasRole($memberRole)) {
                $user->assignRole($memberRole);
            }

            $imported++;
        }

        fclose($handle);

        $this->info("Importação concluída: {$imported} membro(s) criado(s) ou atualizado(s).");

        if ($skipped > 0) {
            $this->warn("{$skipped} linha(s) foram ignoradas.");
        }

        return self::SUCCESS;
    }

    /**
     * @param array<int, string|null> $headers
     * @return array<int, string>
     */
    private function normalizeHeaders(array $headers): array
    {
        return array_map(function ($header): string {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header) ?? '';

            return Str::of(trim($header))->ascii()->lower()->toString();
        }, $headers);
    }

    private function toUtf8(mixed $value): string
    {
        $value = (string) $value;

        if (mb_check_encoding($value, 'UTF-8')) {
            return $value;
        }

        return mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
    }

    /**
     * @return array<string, string>
     */
    private function photoIndex(): array
    {
        $photos = [];

        foreach (Storage::disk('public')->files('membros') as $path) {
            $filename = basename($path);
            $photos[mb_strtolower($filename)] = $filename;
            $photos[mb_strtolower(pathinfo($filename, PATHINFO_FILENAME))] = $filename;
        }

        return $photos;
    }

    /**
     * @param array<string, string> $photos
     */
    private function resolveSequentialPhoto(int $indice, array $photos): ?string
    {
        return $photos[(string) $indice] ?? null;
    }

    private function parseBirthday(mixed $value): ?string
    {
        return $this->nullableValue($value);
    }

    private function nullableValue(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /**
     * @param array<int, string|null> $values
     */
    private function isEmptyRow(array $values): bool
    {
        return collect($values)->every(fn ($value) => trim((string) $value) === '');
    }
}
