<?php

namespace App\Http\Controllers;

use App\Models\Arquivo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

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
                'file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,png,mp4', 'max:20480'], // max 20MB
                'description' => ['nullable', 'string', 'max:255'],
            ],
            [
                'file.required' => __('validation.required', ['attribute' => 'arquivo']),
                'file.mimes' => __('validation.mimes', ['attribute' => 'arquivo', 'values' => 'PDF, DOC, DOCX, JPG, PNG, MP4']),
                'file.max' => __('validation.max.file', ['attribute' => 'arquivo', 'max' => '20480']),
            ]
        );

        $file = $validated['file'];

        // 2. Guardar el archivo en el servidor (dentro de storage/app/public/uploads)
        $path = $file->store('uploads', 'public');

        // 3. Crear el registro en la base de datos
        Arquivo::create([
            'user_id' => Auth::id(),
            'name' => $file->getClientOriginalName(),
            'description' => $validated['description'],
            'path' => $path,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);

        // 4. Redirigir al usuario a una página de éxito (por ahora, el dashboard)
        // con un mensaje de confirmación.
        return redirect()->route('dashboard')->with('status', __('File uploaded successfully!'));
    }
}
