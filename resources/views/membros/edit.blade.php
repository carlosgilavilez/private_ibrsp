<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 md:px-8 py-8 md:py-12">
        <a href="{{ route('membros.index') }}" class="inline-flex items-center text-sm font-semibold text-ibrsp-slate hover:text-ibrsp-dark">← Voltar ao diretório</a>

        <div class="mt-6 rounded-2xl bg-white p-6 md:p-8 shadow-sm border border-gray-100">
            <h1 class="font-serif text-3xl font-bold text-ibrsp-dark">Editar dados do membro</h1>
            <p class="mt-2 text-gray-500">Atualize as informações de {{ $membro->name }}.</p>

            @if (session('status') === 'member-updated')
                <div class="mt-6 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800">Dados atualizados com sucesso.</div>
            @endif

            <form method="POST" action="{{ route('membros.update', $membro) }}" class="mt-8 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nome</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $membro->name) }}" required autofocus class="mt-1 block w-full rounded-xl border-gray-300 focus:border-ibrsp-slate focus:ring-ibrsp-slate">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $membro->email) }}" required class="mt-1 block w-full rounded-xl border-gray-300 focus:border-ibrsp-slate focus:ring-ibrsp-slate">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone</label>
                        <input id="telefone" name="telefone" type="text" value="{{ old('telefone', $membro->telefone) }}" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-ibrsp-slate focus:ring-ibrsp-slate">
                        <x-input-error :messages="$errors->get('telefone')" class="mt-2" />
                    </div>
                    <div>
                        <label for="aniversario" class="block text-sm font-medium text-gray-700">Aniversário</label>
                        <input id="aniversario" name="aniversario" type="text" value="{{ old('aniversario', $membro->aniversario) }}" placeholder="DD/MM" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-ibrsp-slate focus:ring-ibrsp-slate">
                        <x-input-error :messages="$errors->get('aniversario')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <label for="endereco" class="block text-sm font-medium text-gray-700">Endereço</label>
                    <input id="endereco" name="endereco" type="text" value="{{ old('endereco', $membro->endereco) }}" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-ibrsp-slate focus:ring-ibrsp-slate">
                    <x-input-error :messages="$errors->get('endereco')" class="mt-2" />
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('membros.index') }}" class="rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancelar</a>
                    <button type="submit" class="rounded-xl bg-ibrsp-slate px-5 py-3 text-sm font-semibold text-white hover:bg-ibrsp-dark">Salvar alterações</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
