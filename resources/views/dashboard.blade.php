<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Tarjeta de Bienvenida -->
            <div class="bg-white rounded-3xl shadow-md overflow-hidden">
                <div class="p-10">
                    <div class="flex flex-col justify-between">
                        <div>
                            <!-- Badge Superior -->
                            <span class="inline-block bg-ibrsp-badge text-ibrsp-slate font-semibold text-xs px-3 py-1 rounded-full mb-4">
                                Acesso exclusivo para membros
                            </span>

                            <!-- Título Principal -->
                            <h1 class="font-serif text-4xl text-ibrsp-dark font-bold mb-4">
                                Que bom ver você por aqui, {{ explode(' ', Auth::user()->name)[0] }}!
                            </h1>

                            <!-- Párrafo Descriptivo -->
                            <p class="font-sans text-lg text-gray-500 max-w-3xl mb-10">
                                Que a graça e a paz do Senhor estejam com você. Aqui você encontra os materiais oficiais da IBRSP e o espaço de convivência da nossa comunidade.
                            </p>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="flex items-center space-x-4">
                            <!-- Botón Principal -->
                            <a href="{{ route('files.index') }}" class="inline-flex items-center px-6 py-3 bg-ibrsp-slate text-white font-semibold rounded-full hover:bg-ibrsp-dark transition-colors duration-300">
                                Ver materiais oficiais &rarr;
                            </a>

                            <!-- Botón Secundario (Solo para Líderes/Admins) -->
                            @role('Administrador|Líder')
                                <a href="{{ route('files.create') }}" class="inline-flex items-center px-6 py-3 bg-white text-ibrsp-slate font-semibold rounded-full border border-gray-300 hover:bg-gray-50 transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    Novo upload
                                </a>
                            @endrole
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid de Tarjetas de Navegación -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $cardBaseClasses = 'block p-6 rounded-3xl from-ibrsp-dark to-ibrsp-slate bg-gradient-cards text-white min-h-[160px] hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col justify-between';
                    $iconWrapperClasses = 'w-12 h-12 rounded-full bg-white/10 flex items-center justify-center mb-4';
                @endphp

                <!-- Pedidos de Oração -->
                <a href="#" class="{{ $cardBaseClasses }}">
                    <div>
                        <div class="{{ $iconWrapperClasses }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        </div>
                        <h2 class="font-serif text-2xl font-bold">Pedidos de Oração</h2>
                        <p class="font-sans text-sm text-gray-300 mt-1">Compartilhe e interceda</p>
                    </div>
                </a>

                <!-- Materiais Oficiais -->
                <a href="{{ route('files.index') }}" class="{{ $cardBaseClasses }}">
                    <div>
                        <div class="{{ $iconWrapperClasses }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <h2 class="font-serif text-2xl font-bold">Materiais Oficiais</h2>
                        <p class="font-sans text-sm text-gray-300 mt-1">Acesse arquivos e estudos</p>
                    </div>
                </a>

                <!-- Diretório de Membros -->
                <a href="#" class="{{ $cardBaseClasses }}">
                    <div>
                        <div class="{{ $iconWrapperClasses }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h3"/><path d="M7 12h10"/><path d="M7 17h7"/></svg>
                        </div>
                        <h2 class="font-serif text-2xl font-bold">Diretório de Membros</h2>
                        <p class="font-sans text-sm text-gray-300 mt-1">Encontre contatos</p>
                    </div>
                </a>

                <!-- Galeria de Fotos -->
                <a href="#" class="{{ $cardBaseClasses }}">
                    <div>
                        <div class="{{ $iconWrapperClasses }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        </div>
                        <h2 class="font-serif text-2xl font-bold">Galeria de Fotos</h2>
                        <p class="font-sans text-sm text-gray-300 mt-1">Nossos momentos</p>
                    </div>
                </a>

                <!-- Mural da Comunidade -->
                <a href="#" class="{{ $cardBaseClasses }}">
                    <div>
                        <div class="{{ $iconWrapperClasses }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                        </div>
                        <h2 class="font-serif text-2xl font-bold">Mural da Comunidade</h2>
                        <p class="font-sans text-sm text-gray-300 mt-1">Avisos e interações</p>
                    </div>
                </a>

                <!-- Meu Perfil -->
                <a href="{{ route('profile.edit') }}" class="{{ $cardBaseClasses }}">
                    <div>
                        <div class="{{ $iconWrapperClasses }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <h2 class="font-serif text-2xl font-bold">Meu Perfil</h2>
                        <p class="font-sans text-sm text-gray-300 mt-1">Edite suas informações</p>
                    </div>
                </a>
            </div>

            <!-- Sección de Anuncios -->
            <div class="mt-12">
                <!-- Título de la Sección -->
                <div class="flex items-center mb-6">
                    <div class="bg-ibrsp-badge p-3 rounded-full mr-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-ibrsp-slate"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                    </div>
                    <div>
                        <h2 class="font-serif text-3xl text-ibrsp-dark font-bold">Anúncios dos Líderes</h2>
                        <p class="font-sans text-md text-gray-500">Fique por dentro das últimas novidades e comunicados.</p>
                    </div>
                </div>

                <!-- Bento Grid de Anuncios -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Columna Izquierda: Anuncio Destacado -->
                    <div class="md:col-span-2">
                        <div class="bg-ibrsp-dark text-white rounded-3xl p-8 h-full flex flex-col justify-between relative overflow-hidden">
                            <!-- Watermark -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute -right-4 -top-4 w-48 h-48 text-white/5"><path d="M15 3h6v6"/><path d="M10 3.93A9 9 0 1 0 20.07 14"/><path d="M9 21H3v-6"/></svg>
                            
                            <div>
                                <span class="inline-block bg-white/10 text-white font-semibold text-xs px-3 py-1 rounded-full mb-4">Destaque</span>
                                <h3 class="font-serif text-3xl font-bold mb-3">Nova série de estudos sobre o livro de Romanos</h3>
                                <p class="font-sans text-gray-300 max-w-xl">
                                    A partir do próximo domingo, iniciaremos uma jornada profunda pelos ensinamentos do apóstolo Paulo na carta aos Romanos. Prepare seu coração!
                                </p>
                            </div>
                            <div class="flex items-center mt-8">
                                <div class="h-10 w-10 bg-ibrsp-slate rounded-full flex items-center justify-center border-2 border-white/20 mr-3">
                                    <span class="text-white font-semibold">MR</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-white">Pr. Marcos Ribeiro</p>
                                    <p class="text-sm text-gray-400">Pastor Titular • Publicado hoje</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha: Otros Anuncios -->
                    <div class="md:col-span-1 flex flex-col gap-6">
                        <!-- Anuncio 1 -->
                        <div class="bg-white rounded-3xl p-6 border border-gray-200 flex flex-col justify-between h-full">
                            <div>
                                <h3 class="font-serif text-xl text-ibrsp-dark font-bold mb-2">Assembleia ordinária trimestral</h3>
                                <p class="font-sans text-gray-500 text-sm">
                                    Convocamos todos os membros para nossa assembleia no dia 28. Sua presença é fundamental.
                                </p>
                            </div>
                            <div class="flex items-center mt-6">
                                <div class="h-9 w-9 bg-ibrsp-badge rounded-full flex items-center justify-center mr-3">
                                    <span class="text-ibrsp-slate font-semibold text-sm">AV</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-sm text-ibrsp-dark">Pb. André Vasconcelos</p>
                                    <p class="text-xs text-gray-400">Secretaria • Publicado ontem</p>
                                </div>
                            </div>
                        </div>

                        <!-- Anuncio 2 -->
                        <div class="bg-white rounded-3xl p-6 border border-gray-200">
                            <h3 class="font-serif text-xl text-ibrsp-dark font-bold mb-2">Campanha do Agasalho</h3>
                            <p class="font-sans text-gray-500 text-sm">As doações podem ser entregues na secretaria até o final do mês. Participe!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección Resumo do Mural -->
            <div class="mt-8">
                <div class="bg-white rounded-3xl border border-gray-200 overflow-hidden">
                    <!-- Cabecera de la tarjeta -->
                    <div class="p-6 flex justify-between items-center border-b border-gray-200">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-ibrsp-slate mr-3"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                            <h2 class="font-serif text-2xl text-ibrsp-dark font-bold">Resumo do Mural</h2>
                        </div>
                        <a href="#" class="text-sm font-semibold text-ibrsp-slate hover:text-ibrsp-dark transition-colors duration-300">
                            Abrir mural &rarr;
                        </a>
                    </div>

                    <!-- Contenido (Lista de mensajes) -->
                    <div>
                        <!-- Mensaje 1 -->
                        <div class="p-6 flex space-x-4">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 bg-ibrsp-badge rounded-full flex items-center justify-center">
                                    <span class="text-ibrsp-slate font-semibold text-sm">CS</span>
                                </div>
                            </div>
                            <div class="flex-grow">
                                <div class="flex items-baseline space-x-2">
                                    <p class="font-semibold text-ibrsp-dark">Carlos Silva</p>
                                    <p class="text-xs text-gray-400">há 2 horas</p>
                                </div>
                                <p class="mt-1 text-gray-600">Paz do Senhor, irmãos! Gostaria de lembrar a todos sobre o nosso mutirão de limpeza no próximo sábado. Toda ajuda é bem-vinda!</p>
                                <a href="#" class="text-xs text-gray-500 hover:text-ibrsp-slate mt-2 inline-block">2 resposta(s)</a>
                            </div>
                        </div>

                        <!-- Mensaje 2 -->
                        <div class="p-6 flex space-x-4 border-t border-gray-200">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 bg-ibrsp-badge rounded-full flex items-center justify-center">
                                    <span class="text-ibrsp-slate font-semibold text-sm">LM</span>
                                </div>
                            </div>
                            <div class="flex-grow">
                                <div class="flex items-baseline space-x-2">
                                    <p class="font-semibold text-ibrsp-dark">Lígia Mendes</p>
                                    <p class="text-xs text-gray-400">há 5 horas</p>
                                </div>
                                <p class="mt-1 text-gray-600">Alguém teria uma cadeira de bebê para emprestar por uma semana? A nossa quebrou e estamos aguardando a nova chegar.</p>
                                <a href="#" class="text-xs text-gray-500 hover:text-ibrsp-slate mt-2 inline-block">5 resposta(s)</a>
                            </div>
                        </div>

                        <!-- Mensaje 3 -->
                        <div class="p-6 flex space-x-4 border-t border-gray-200">
                            <div class="flex-shrink-0 h-10 w-10 bg-ibrsp-badge rounded-full flex items-center justify-center">
                                <span class="text-ibrsp-slate font-semibold text-sm">JA</span>
                            </div>
                            <div class="flex-grow">
                                <div class="flex items-baseline space-x-2">
                                    <p class="font-semibold text-ibrsp-dark">Joana Almeida</p>
                                    <p class="text-xs text-gray-400">ontem</p>
                                </div>
                                <p class="mt-1 text-gray-600">Agradeço a todos pelas orações pela recuperação da minha mãe. Ela já está em casa e se sentindo muito melhor!</p>
                                <a href="#" class="text-xs text-gray-500 hover:text-ibrsp-slate mt-2 inline-block">12 resposta(s)</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>