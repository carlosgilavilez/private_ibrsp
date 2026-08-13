<?php

namespace App\Console\Commands;

use App\Models\Arquivo; // Asegúrate de que tu modelo se llame Arquivo
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RenameMemberPhotos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'photos:rename-members';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Renombra las fotos existentes en storage/app/public/membros a nombres enumerados y actualiza la base de datos.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando el proceso de renombrado de fotos de miembros...');

        $directory = 'membros';
        $disk = 'public'; // El disco que apunta a storage/app/public

        // Obtener todos los archivos en el directorio 'membros'
        // Usamos allFiles() para obtener todos los archivos, incluyendo los de subdirectorios si los hubiera,
        // aunque para este caso específico de 'membros' esperamos que estén directamente dentro.
        $filesInStorage = Storage::disk($disk)->files($directory);

        if (empty($filesInStorage)) {
            $this->comment('No se encontraron fotos en la carpeta ' . $directory . '.');
            return Command::SUCCESS;
        }

        $this->info('Se encontraron ' . count($filesInStorage) . ' fotos en la carpeta ' . $directory . '.');

        $count = 0;
        // Ordenar los archivos para asegurar un renombramiento consistente si el orden importa
        sort($filesInStorage);

        foreach ($filesInStorage as $oldPath) {
            $count++;
            $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
            $newFileName = $count . '.' . $extension;
            $newPath = $directory . '/' . $newFileName;
            
            DB::transaction(function () use ($disk, $oldPath, $newPath, $newFileName) {
                try {
                    // 1. Renombrar el archivo físico
                    Storage::disk($disk)->move($oldPath, $newPath);
                    $this->comment('Renombrado: ' . $oldPath . ' -> ' . $newPath);
    
                    // 2. Actualizar el registro en la base de datos
                    // Es más seguro buscar por el nombre del archivo que por la ruta completa.
                    $oldFileName = basename($oldPath);
                    Arquivo::where('name', $oldFileName)->update(['name' => $newFileName, 'path' => $newPath]);
                } catch (\Exception $e) {
                    $this->error('Error procesando ' . $oldPath . ': ' . $e->getMessage());
                    // Si algo falla, revertir el renombrado del archivo si ya se movió
                    if (Storage::disk($disk)->exists($newPath)) {
                        Storage::disk($disk)->move($newPath, $oldPath);
                        $this->comment('Revertido: ' . $newPath . ' -> ' . $oldPath);
                    }
                    // La transacción hará rollback de los cambios en la BD.
                    throw $e; // Detener el proceso si hay un error
                }
            });
        }

        $this->info('Proceso de renombrado completado. Se renombraron ' . $count . ' archivos.');

        return Command::SUCCESS;
    }
}
