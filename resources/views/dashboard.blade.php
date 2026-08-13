<x-app-layout>
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 md:px-8 py-6 md:py-8">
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
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 w-full">

                <!-- Pedidos de Oração -->
            <a href="#" class="flex flex-col min-h-[200px] md:min-h-[250px] p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] bg-gradient-to-br from-[#1c2c3b] to-[#4a5e6f] shadow-lg active:scale-[0.98] md:hover:-translate-y-1.5 transition-all duration-300 border border-white/5 relative overflow-hidden group">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-auto border border-white/10">
                        <svg class="w-8 h-8 text-white stroke-2 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                <div class="mt-auto">
                    <h3 class="text-xl md:text-[1.35rem] font-serif font-semibold text-white mb-1 md:mb-2 tracking-wide">Pedidos de Oração</h3>
                    <p class="text-sm md:text-[0.95rem] text-gray-300 font-sans leading-relaxed">Compartilhe seu pedido e interceda pelos irmãos.</p>
                    </div>
                </a>

                <!-- Materiais Oficiais -->
            <a href="{{ route('files.index') }}" class="flex flex-col min-h-[200px] md:min-h-[250px] p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] bg-gradient-to-br from-[#1c2c3b] to-[#4a5e6f] shadow-lg active:scale-[0.98] md:hover:-translate-y-1.5 transition-all duration-300 border border-white/5 relative overflow-hidden group">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-auto border border-white/10">
                        <svg class="w-8 h-8 text-white stroke-2 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                        </svg>
                    </div>
                    <div class="mt-auto">
                        <h3 class="text-xl md:text-[1.35rem] font-serif font-semibold text-white mb-1 md:mb-2 tracking-wide">Materiais Oficiais</h3>
                        <p class="text-sm md:text-[0.95rem] text-gray-300 font-sans leading-relaxed">Acesse arquivos e estudos</p>
                    </div>
                </a>

                <!-- Diretório de Membros -->
                <a href="{{ route('membros.index') }}" class="flex flex-col min-h-[200px] md:min-h-[250px] p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] bg-gradient-to-br from-ibrsp-dark to-ibrsp-slate shadow-lg hover:-translate-y-1 hover:shadow-2xl active:scale-[0.98] transition-all duration-300 border border-slate-700/60 relative overflow-hidden group">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-auto border border-white/10">
                        <svg class="w-10 h-10 text-white stroke-2 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-1a4 4 0 00-5-3.87M17 20H7m10 0v-1c0-.94-.33-1.8-.88-2.47M7 20H2v-1a4 4 0 015-3.87M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </div>
                    <div class="mt-auto">
                        <h3 class="text-xl md:text-[1.35rem] font-serif font-semibold text-white mb-1 md:mb-2 tracking-wide">Diretório de Membros</h3>
                        <p class="text-sm md:text-[0.95rem] text-gray-300 font-sans leading-relaxed">Encontre contatos</p>
                    </div>
                </a>

                <!-- Galeria de Fotos -->
                <a href="#" class="flex flex-col min-h-[200px] md:min-h-[250px] p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] bg-gradient-to-br from-[#1c2c3b] to-[#4a5e6f] shadow-lg active:scale-[0.98] md:hover:-translate-y-1.5 transition-all duration-300 border border-white/5 relative overflow-hidden group">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-auto border border-white/10">
                        <svg class="w-8 h-8 text-white stroke-2 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                    </div>
                    <div class="mt-auto">
                        <h3 class="text-xl md:text-[1.35rem] font-serif font-semibold text-white mb-1 md:mb-2 tracking-wide">Galeria de Fotos</h3>
                        <p class="text-sm md:text-[0.95rem] text-gray-300 font-sans leading-relaxed">Nossos momentos</p>
                    </div>
                </a>

                <!-- Mural da Comunidade -->
                <a href="#" class="flex flex-col min-h-[200px] md:min-h-[250px] p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] bg-gradient-to-br from-[#1c2c3b] to-[#4a5e6f] shadow-lg active:scale-[0.98] md:hover:-translate-y-1.5 transition-all duration-300 border border-white/5 relative overflow-hidden group">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-auto border border-white/10">
                        <svg class="w-8 h-8 text-white stroke-2 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                    </div>
                    <div class="mt-auto">
                        <h3 class="text-xl md:text-[1.35rem] font-serif font-semibold text-white mb-1 md:mb-2 tracking-wide">Mural da Comunidade</h3>
                        <p class="text-sm md:text-[0.95rem] text-gray-300 font-sans leading-relaxed">Avisos e interações</p>
                    </div>
                </a>

                <!-- Meu Perfil -->
                <a href="{{ route('profile.edit') }}" class="flex flex-col min-h-[200px] md:min-h-[250px] p-6 md:p-8 rounded-[1.5rem] md:rounded-[2rem] bg-gradient-to-br from-[#1c2c3b] to-[#4a5e6f] shadow-lg active:scale-[0.98] md:hover:-translate-y-1.5 transition-all duration-300 border border-white/5 relative overflow-hidden group">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mb-auto border border-white/10">
                        <svg class="w-8 h-8 text-white stroke-2 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div class="mt-auto">
                        <h3 class="text-xl md:text-[1.35rem] font-serif font-semibold text-white mb-1 md:mb-2 tracking-wide">Meu Perfil</h3>
                        <p class="text-sm md:text-[0.95rem] text-gray-300 font-sans leading-relaxed">Edite suas informações</p>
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
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 w-full mt-6 md:mt-8">
                    <!-- Columna Izquierda: Anuncio Destacado -->
                    <div class="md:col-span-2">
                        <div class="relative overflow-hidden bg-gradient-to-br from-[#000B18] to-[#002845] rounded-[1.5rem] md:rounded-[2rem] p-6 sm:p-8 md:p-10 shadow-xl flex flex-col justify-between min-h-[280px] md:min-h-[340px] lg:col-span-2 group border border-[#003459]">
                            <!-- Watermark -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute -right-10 -top-10 md:-right-6 md:-top-6 w-40 h-40 md:w-56 md:h-56 text-white/5 transition-all duration-500 group-hover:scale-110"><path d="M15 3h6v6"/><path d="M10 3.93A9 9 0 1 0 20.07 14"/><path d="M9 21H3v-6"/></svg>
                            
                            <div>
                                <span class="inline-block bg-white/10 text-white font-semibold text-xs px-3 py-1 rounded-full mb-4">Destaque</span>
                                <h2 class="text-2xl sm:text-3xl md:text-4xl font-serif font-bold text-white mb-3 md:mb-4 leading-tight tracking-wide">Nova série de estudos sobre o livro de Romanos</h2>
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
