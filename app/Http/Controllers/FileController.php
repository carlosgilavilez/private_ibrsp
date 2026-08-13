<?php

namespace App\Http\Controllers;

use App\Models\Arquivo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    /**
     * Muestra una lista de los archivos.
     */
    public function index(): View
    {
        // Usamos with('user') para precargar la relación y evitar N+1 queries.
        $files = Arquivo::with('user')->latest()->get();

        return view('files.index', ['files' => $files]);
    }

    /**
     * Muestra el formulario para crear un nuevo archivo.
     */
    public function create(): View
    {
        return view('files.create');
    }

    /**
     * Guarda un nuevo archivo en el almacenamiento y en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validar los datos del formulario
        $validated = $request->validate(
            [
                'file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,mp4', 'max:20480'], // max 20MB
                'description' => ['nullable', 'string', 'max:255'],
                'upload_type' => ['nullable', 'string', 'in:membros,galeria,geral'], // Define los directorios permitidos
            ],
            [
                'file.required' => __('validation.required', ['attribute' => 'arquivo']),
                'file.mimes' => __('validation.mimes', ['attribute' => 'arquivo', 'values' => 'PDF, DOC, DOCX, JPG, PNG, MP4']),
                'file.max' => __('validation.max.file', ['attribute' => 'arquivo', 'max' => '20480']),
                'upload_type.in' => __('validation.in', ['attribute' => 'tipo de upload']),
            ]
        );

        $file = $validated['file'];

        DB::beginTransaction();
        try {
            // 2. Determinar el directorio y el nuevo nombre del archivo
            $directory = $validated['upload_type'] ?? 'uploads';
            $newFileName = $this->generateNextFilename($directory, $file->getClientOriginalExtension());

            // Guardar el archivo con el nuevo nombre
            $path = $file->storeAs($directory, $newFileName, 'public');
            
            // 3. Crear el registro en la base de datos
            Arquivo::create([
                'user_id' => Auth::id(),
                'name' => $newFileName,
                'description' => $validated['description'] ?? null,
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);

            DB::commit();

            // 4. Redirigir al usuario a una página de éxito (por ahora, el dashboard)
            // con un mensaje de confirmación.
            return redirect()->route('dashboard')->with('status', __('File uploaded successfully!'));
        } catch (\Exception $e) {
            DB::rollBack();

            // Si ya se subió un archivo, lo eliminamos para evitar huérfanos
            if (isset($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            // Log del error y mensaje al usuario
            \Log::error('Fallo en la subida de archivo: ' . $e->getMessage());
            return back()->withInput()->with('error', __('Something went wrong.'));
        }
    }

    /**
     * Genera el siguiente nombre de archivo numérico para un directorio dado.
     *
     * @param string $directory
     * @param string $extension
     * @return string
     */
    private function generateNextFilename(string $directory, string $extension): string
    {
        $numbers = collect(Storage::disk('public')->files($directory))
            ->map(fn (string $path) => (int) pathinfo($path, PATHINFO_FILENAME))
            ->filter(fn (int $number) => $number > 0);

        return (($numbers->max() ?? 0) + 1) . '.' . $extension;
    }
}
