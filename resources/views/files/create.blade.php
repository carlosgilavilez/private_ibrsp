<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 md:py-12">
        <a href="{{ route('files.index') }}" class="inline-flex items-center text-sm font-semibold text-ibrsp-slate hover:text-ibrsp-dark mb-6"><svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>Voltar aos materiais</a>
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-10">
            <span class="inline-block bg-ibrsp-badge text-ibrsp-slate font-semibold text-xs px-3 py-1 rounded-full mb-4">Administração</span>
            <h1 class="font-serif text-4xl font-bold text-ibrsp-dark">Novo material</h1>
            <p class="mt-2 text-gray-500">Envie um arquivo para a área exclusiva de membros.</p>
            <form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data" class="mt-8 space-y-6">
                @csrf
                <div>
                    <x-input-label for="file" value="Arquivo" />
                    <input id="file" name="file" type="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.mp4" class="mt-2 block w-full rounded-xl border-gray-300 text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-ibrsp-badge file:px-4 file:py-2 file:font-semibold file:text-ibrsp-slate hover:file:bg-[#dbe8b5] focus:border-ibrsp-slate focus:ring-ibrsp-slate" />
                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                    <p class="mt-2 text-xs text-gray-400">PDF, DOC, DOCX, JPG, JPEG, PNG ou MP4. Tamanho máximo: 20 MB.</p>
                </div>
                <div>
                    <x-input-label for="upload_type" value="Categoria" />
                    <select id="upload_type" name="upload_type" class="mt-2 block w-full rounded-xl border-gray-300 text-gray-700 focus:border-ibrsp-slate focus:ring-ibrsp-slate">
                        <option value="geral" @selected(old('upload_type') === 'geral')>Materiais gerais</option>
                        <option value="galeria" @selected(old('upload_type') === 'galeria')>Galeria</option>
                        <option value="membros" @selected(old('upload_type') === 'membros')>Membros</option>
                    </select>
                    <x-input-error :messages="$errors->get('upload_type')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="description" value="Descrição (opcional)" />
                    <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-xl border-gray-300 text-gray-700 focus:border-ibrsp-slate focus:ring-ibrsp-slate">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end pt-2">
                    <a href="{{ route('files.index') }}" class="inline-flex justify-center px-5 py-3 rounded-full border border-gray-300 font-semibold text-gray-600 hover:bg-gray-50">Cancelar</a>
                    <button type="submit" class="inline-flex justify-center px-5 py-3 rounded-full bg-ibrsp-slate text-white font-semibold hover:bg-ibrsp-dark transition-colors">Enviar material</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
