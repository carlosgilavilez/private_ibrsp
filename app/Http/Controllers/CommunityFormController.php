<?php

namespace App\Http\Controllers;

use App\Models\CommunityForm;
use App\Models\FormAttachment;
use App\Models\FormResponse;
use App\Support\FilePreview;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CommunityFormController extends Controller
{
    public function index(Request $request)
    {
        return view('forms.index', [
            'forms' => CommunityForm::visibleTo($request->user())->withCount('responses')->latest()->paginate(12),
        ]);
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->canManageContent(), 403);
        return view('forms.edit', ['form' => new CommunityForm(['status' => 'rascunho', 'category' => 'participacao', 'fields' => []])]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->canManageContent(), 403);
        $data = $this->validated($request);
        $paths = [];
        try {
            $form = DB::transaction(function () use ($request, $data, &$paths) {
                $form = CommunityForm::create($data + ['user_id' => $request->user()->id]);
                foreach ($request->file('attachments', []) as $upload) {
                    $this->attach($form, $upload, $request->user()->id, $paths);
                }
                return $form;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($paths);
            throw $e;
        }
        return redirect()->route('forms.show', $form)->with('status', 'Formulário criado.');
    }

    public function show(Request $request, CommunityForm $form)
    {
        abort_unless($form->canBeViewedBy($request->user()), 403);
        $form->load('attachments')->loadCount('responses');
        $response = $form->responses()->with('attachments')->where('user_id', $request->user()->id)->first();
        return view($request->header('X-Portal-Dialog') === '1' ? 'forms.dialog' : 'forms.show', compact('form', 'response'));
    }

    public function edit(Request $request, CommunityForm $form)
    {
        abort_unless($request->user()->canManageContent(), 403);
        return view('forms.edit', ['form' => $form->load('attachments')->loadCount('responses')]);
    }

    public function update(Request $request, CommunityForm $form)
    {
        abort_unless($request->user()->canManageContent(), 403);
        $data = $this->validated($request, $form);
        $paths = [];
        try {
            DB::transaction(function () use ($request, $form, $data, &$paths) {
                $form->update($data);
                foreach ($request->file('attachments', []) as $upload) {
                    $this->attach($form, $upload, $request->user()->id, $paths);
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($paths);
            throw $e;
        }
        return redirect()->route('forms.show', $form)->with('status', 'Formulário atualizado.');
    }

    public function submit(Request $request, CommunityForm $form)
    {
        abort_unless($form->canBeViewedBy($request->user()), 403);
        abort_unless($form->isOpen(), 403, 'Este formulário não está recebendo respostas.');
        if ($form->responses()->where('user_id', $request->user()->id)->exists()) {
            throw ValidationException::withMessages(['answers' => 'Você já respondeu a este formulário. Sua resposta está salva abaixo.']);
        }
        $rules = ['answers' => ['nullable', 'array:'.implode(',', array_column($form->fields, 'key'))]];
        $attributes = [];
        foreach ($form->fields as $field) {
            $key = 'answers.'.$field['key'];
            $attributes[$key] = $field['label'];
            $rules[$key] = [$field['required'] ? 'required' : 'nullable'];
            $rules[$key] = array_merge($rules[$key], match ($field['type']) {
                'text' => ['string', 'max:1000'], 'textarea' => ['string', 'max:5000'],
                'number' => ['numeric', 'between:0,1000000'], 'date' => ['date_format:Y-m-d'],
                'select' => ['string', Rule::in($field['options'])],
                'checkboxes' => ['array', 'max:40'],
                'file' => ['file', 'mimes:'.FilePreview::UPLOAD_TYPES, 'max:20480'],
            });
            if ($field['type'] === 'checkboxes') {
                $rules[$key.'.*'] = ['string', 'distinct', Rule::in($field['options'])];
            }
        }
        $data = $request->validate($rules, [], $attributes);
        $paths = [];
        try {
            DB::transaction(function () use ($request, $form, $data, &$paths) {
                $answers = [];
                foreach ($form->fields as $field) {
                    if ($field['type'] !== 'file') {
                        $answers[$field['key']] = $data['answers'][$field['key']] ?? null;
                    }
                }
                $response = $form->responses()->create(['user_id' => $request->user()->id, 'answers' => $answers]);
                foreach ($form->fields as $field) {
                    if ($field['type'] === 'file' && $request->hasFile('answers.'.$field['key'])) {
                        $this->attach($form, $request->file('answers.'.$field['key']), $request->user()->id, $paths, $response, $field['key']);
                    }
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($paths);
            if ($e instanceof QueryException && $form->responses()->where('user_id', $request->user()->id)->exists()) {
                throw ValidationException::withMessages(['answers' => 'Sua resposta já foi recebida.']);
            }
            throw $e;
        }
        if ($request->expectsJson()) {
            $request->session()->flash('status', 'Resposta recebida. Obrigado por participar!');
            return response()->json(['redirect' => route('forms.show', $form)]);
        }
        return redirect()->route('forms.show', $form)->with('status', 'Resposta recebida. Obrigado por participar!');
    }

    public function responses(Request $request, CommunityForm $form)
    {
        abort_unless($request->user()->canManageContent(), 403);
        return view('forms.responses', ['form' => $form, 'responses' => $form->responses()->with(['user', 'attachments'])->latest()->paginate(15)]);
    }

    public function export(Request $request, CommunityForm $form)
    {
        abort_unless($request->user()->canManageContent(), 403);
        return response()->streamDownload(function () use ($form) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_merge(['Recebido em', 'Membro'], array_column($form->fields, 'label')), ';', '"', '');
            foreach ($form->responses()->with(['user', 'attachments'])->orderBy('id')->lazy(100) as $response) {
                $row = [$response->created_at->format('d/m/Y H:i'), $response->user?->name ?? 'Membro'];
                foreach ($form->fields as $field) {
                    $value = $field['type'] === 'file'
                        ? $response->attachments->where('field_key', $field['key'])->pluck('original_name')->implode(', ')
                        : ($response->answers[$field['key']] ?? '');
                    $row[] = is_array($value) ? implode(', ', $value) : (string) $value;
                }
                $row = array_map(fn ($value) => preg_match('/^[\s]*[=+\-@]/u', $value) ? "'".$value : $value, $row);
                fputcsv($out, $row, ';', '"', '');
            }
            fclose($out);
        }, Str::slug($form->title).'-respostas.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store']);
    }

    public function destroy(Request $request, CommunityForm $form)
    {
        abort_unless($request->user()->canManageContent(), 403);
        $form->delete();
        return redirect()->route('forms.index')->with('status', 'Formulário arquivado. As respostas e os arquivos foram preservados.');
    }

    public function attachment(Request $request, FormAttachment $attachment)
    {
        abort_unless($attachment->canBeViewedBy($request->user()), 403);
        return view('forms.attachment', compact('attachment'));
    }

    public function preview(Request $request, FormAttachment $attachment)
    {
        abort_unless($attachment->canBeViewedBy($request->user()), 403);
        return FilePreview::response($attachment->path);
    }

    public function download(Request $request, FormAttachment $attachment)
    {
        abort_unless($attachment->canBeViewedBy($request->user()), 403);
        abort_unless(Storage::disk('local')->exists($attachment->path), 404);
        return Storage::disk('local')->download($attachment->path, $attachment->original_name, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    private function validated(Request $request, ?CommunityForm $form = null): array
    {
        $locked = $form?->responses()->exists() ?? false;
        $rules = [
            'title' => ['required', 'string', 'max:200'], 'description' => ['nullable', 'string', 'max:5000'],
            'category' => ['required', Rule::in(array_keys(CommunityForm::CATEGORIES))],
            'status' => ['required', Rule::in(array_keys(CommunityForm::STATUSES))],
            'closes_at' => ['nullable', 'date_format:Y-m-d\\TH:i'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:'.FilePreview::UPLOAD_TYPES, 'max:20480'],
        ];
        if (! $locked) {
            $rules += [
                'fields' => ['required', 'array', 'min:1', 'max:30'],
                'fields.*.label' => ['required', 'string', 'max:200'],
                'fields.*.type' => ['required', Rule::in(array_keys(CommunityForm::FIELD_TYPES))],
                'fields.*.required' => ['nullable', 'boolean'],
                'fields.*.options' => ['nullable', 'string', 'max:6000'],
            ];
        }
        $data = $request->validate($rules);
        unset($data['attachments']);
        if ($locked) {
            if ($data['status'] === 'rascunho') {
                throw ValidationException::withMessages(['status' => 'Um formulário com respostas pode ficar aberto ou encerrado.']);
            }
            $data['fields'] = $form->fields;
        } else {
            $data['fields'] = array_map(function ($field, $index) {
                $options = [];
                if (in_array($field['type'], ['select', 'checkboxes'], true)) {
                    $options = array_values(array_unique(array_filter(array_map('trim', preg_split('/\R/u', $field['options'] ?? '')))));
                    if (count($options) < 2 || count($options) > 40 || collect($options)->contains(fn ($s) => mb_strlen($s) > 150)) {
                        throw ValidationException::withMessages(['fields.'.$index.'.options' => 'Informe de 2 a 40 opções diferentes, uma por linha, com até 150 caracteres cada.']);
                    }
                }
                return ['key' => 'f_'.Str::lower((string) Str::ulid()), 'label' => trim($field['label']), 'type' => $field['type'], 'required' => (bool) ($field['required'] ?? false), 'options' => $options];
            }, array_values($data['fields']), array_keys(array_values($data['fields'])));
        }
        return $data;
    }

    private function attach(CommunityForm $form, UploadedFile $upload, int $userId, array &$paths, ?FormResponse $response = null, ?string $fieldKey = null): void
    {
        $path = $upload->store('formularios/'.$form->id, 'local');
        if (! $path) {
            throw new \RuntimeException('Não foi possível salvar o arquivo.');
        }
        $paths[] = $path;
        FormAttachment::create([
            'community_form_id' => $form->id, 'form_response_id' => $response?->id, 'user_id' => $userId,
            'field_key' => $fieldKey, 'path' => $path, 'original_name' => mb_substr(basename($upload->getClientOriginalName()), 0, 250),
            'mime_type' => $upload->getMimeType() ?: 'application/octet-stream', 'size' => $upload->getSize(),
        ]);
    }
}
