<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-2xl text-gray-800 leading-tight">
            Início
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                {{-- Tarjeta: Materiais Oficiais --}}
                <a href="{{ route('files.index') }}" class="block p-8 bg-gradient-elegant text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 ease-in-out">
                    <h3 class="font-serif text-2xl font-bold mb-2">Materiais Oficiais</h3>
                    <p class="font-sans opacity-80">Acesse estudos, sermões e documentos da liderança.</p>
                </a>

                {{-- Tarjeta: Mural da Comunidade --}}
                <a href="#" class="block p-8 bg-gradient-elegant text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 ease-in-out">
                    <h3 class="font-serif text-2xl font-bold mb-2">Mural da Comunidade</h3>
                    <p class="font-sans opacity-80">Compartilhe testemunhos e mensagens com a igreja.</p>
                </a>

                {{-- Tarjeta: Pedidos de Oração --}}
                <a href="#" class="block p-8 bg-gradient-elegant text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 ease-in-out">
                    <h3 class="font-serif text-2xl font-bold mb-2">Pedidos de Oração</h3>
                    <p class="font-sans opacity-80">Envie seus pedidos e ore pelos irmãos.</p>
                </a>

                {{-- Tarjeta: Diretório de Membros --}}
                <a href="#" class="block p-8 bg-gradient-elegant text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 ease-in-out">
                    <h3 class="font-serif text-2xl font-bold mb-2">Diretório de Membros</h3>
                    <p class="font-sans opacity-80">Encontre informações de contato dos membros.</p>
                </a>

                {{-- Tarjeta: Galeria de Fotos --}}
                <a href="#" class="block p-8 bg-gradient-elegant text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 ease-in-out">
                    <h3 class="font-serif text-2xl font-bold mb-2">Galeria de Fotos</h3>
                    <p class="font-sans opacity-80">Veja os momentos especiais da nossa comunidade.</p>
                </a>

                {{-- Tarjeta: Meu Perfil --}}
                <a href="{{ route('profile.edit') }}" class="block p-8 bg-gradient-elegant text-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 ease-in-out">
                    <h3 class="font-serif text-2xl font-bold mb-2">Meu Perfil</h3>
                    <p class="font-sans opacity-80">Atualize suas informações pessoais e foto.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
