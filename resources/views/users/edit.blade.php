<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 md:px-8 py-8 md:py-12">
        <a href="{{ route('users.index') }}" class="inline-flex items-center text-sm font-semibold text-ibrsp-slate transition hover:text-ibrsp-dark">← Voltar à gestão de usuários</a>

        <div class="mt-6 overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-950 shadow-xl">
            <div class="border-b border-white/10 px-6 py-6 md:px-8">
                <span class="inline-block rounded-full bg-amber-400/15 px-3 py-1 text-xs font-semibold text-amber-200">Editando</span>
                <h1 class="mt-3 font-serif text-3xl font-bold text-white">Editar Usuário</h1>
                <p class="mt-2 text-slate-300">Atualize os dados e o papel de acesso de <span class="font-semibold text-white">{{ $user->name }}</span>.</p>
            </div>

            <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-6 px-6 py-8 md:px-8">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-200">Nome</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" class="mt-2 block w-full rounded-xl border-slate-600 bg-white/10 text-white placeholder:text-slate-400 focus:border-sky-300 focus:ring-sky-300">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-300" />
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-200">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="mt-2 block w-full rounded-xl border-slate-600 bg-white/10 text-white placeholder:text-slate-400 focus:border-sky-300 focus:ring-sky-300">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
                </div>

                <!-- Role -->
                <div>
                    <label for="role" class="block text-sm font-medium text-slate-200">Papel de acesso</label>
                    <select id="role" name="role" required class="mt-2 block w-full rounded-xl border-slate-600 bg-slate-800 text-white focus:border-sky-300 focus:ring-sky-300">
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}" @selected(old('role', $user->getRoleNames()->first()) == $role->name)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2 text-red-300" />
                </div>

                <hr class="border-white/10">

                <p class="text-sm text-slate-400">Deixe os campos de senha em branco para não alterá-la.</p>

                <!-- Password -->
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-200">Nova Senha</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" class="mt-2 block w-full rounded-xl border-slate-600 bg-white/10 text-white focus:border-sky-300 focus:ring-sky-300">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-200">Confirmar Nova Senha</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="mt-2 block w-full rounded-xl border-slate-600 bg-white/10 text-white focus:border-sky-300 focus:ring-sky-300">
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('users.index') }}" class="rounded-xl border border-slate-500 px-5 py-3 text-center text-sm font-semibold text-slate-100 transition hover:bg-white/10">Cancelar</a>
                    <button type="submit" class="rounded-xl bg-sky-400 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-300">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>