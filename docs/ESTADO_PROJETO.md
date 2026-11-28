# Estado de IBRSP

Atualizado em 28/11/2026. Responsável: Carlos Gil. Laravel 12/Blade, interface pt-BR.

Execução retomada por Carlos em 27/11/2026 com a instrução «continua». A pausa ao final deste documento é histórica; continuar as tarefas autorizadas a partir do estado comprovado.

## Entrega comprovada

Aplicação em https://diverse-lightsalmon-goose-67.hostingersite.com/login. Login de administrador e membro verificados. «Ver como membro», separação Orações/Participação em atividades, impressão/PDF, cinza suave, pop-ups e visual mais minimalista publicados e verificados em 28/11. Localhost é somente ferramenta de teste.

Hostinger próprio de Carlos, domínio temporário `/domains/diverse-lightsalmon-goose-67.hostingersite.com`. Aplicação, .env, SQLite e arquivos privados em `ibrsp-app`, fora de `public_html`. PHP/SQLite remotos funcionam; SSH não foi habilitado. APP_KEY e contas existentes foram preservadas. APP_DEBUG=false, IBRSP_DEMO=false, IBRSP_REVIEW=true, sessões em arquivo, MAIL_MAILER=log. Recuperação por e-mail e entrega SMTP continuam pendentes.

Os acessos genéricos vigentes estão no .env local, em IBRSP_REVIEW_URL, IBRSP_ADMIN_EMAIL, IBRSP_ADMIN_PASSWORD, IBRSP_MEMBER_EMAIL e IBRSP_MEMBER_PASSWORD, com cópia privada em `storage/app/private/project-context/access-review.json`. As contas de revisão ficam fora do diretório. Não copiar senhas para Git, skills ou documentação, nem restaurar snapshots antigos sobre a base atual.

## Conteúdo e módulos

- Diretório com 98 fichas reais e 85 retratos, fonte original de julho de 2025 já fornecida por Carlos: CSV, Word e fotos em `storage/app/private/project-archive/sources`. Todos os sete campos de cada ficha e os hashes dos retratos foram conferidos. E-mails compartilhados e uma pessoa sem e-mail foram preservados. Treze fichas sem retrato identificado usam iniciais. A tabela members é independente de users; importar fichas não cria contas. Carlos pediu 40 fichas por página e retratos maiores: ambos publicados e verificados, com marcos de 144 px e enquadramentos individuais privados.
- Biblioteca com 66 registros ativos: 61 arquivos originais de EBD (55 PPTX, cinco PDF e um DOCX), cartaz histórico de oração de 24/11/2026, formulário original e links reais de pregações/entrevista. Arquivos privados no servidor. Procedência e hashes em `project-context/source-20261127`. Quatro comunicados reais publicados. Exemplos anteriores arquivados; cinco contas Exemplo arquivadas.
- **Publicado em 28/11:** dois módulos principais, **Orações** (coração) e **Participação em atividades**. Orações inclui formulário, acompanhamento, impressão e PDF, sempre segundo audiência e filtro. A decisão substitui Formulários → Orações de 27/11, ainda descrita nas evidências históricas abaixo.
- Liderança cria formulários de participação, cadastro, pesquisa ou outros. Perguntas curtas/longas, uma ou várias opções, número, data e arquivo; campos obrigatórios, prazo, rascunho/aberto/encerrado, arquivos de apoio, respostas e CSV privado. Uma resposta por conta; perguntas com respostas são preservadas. Respostas e anexos são vistos pelo autor e pela liderança. Arquivar preserva registros e binários.
- No servidor foi criado e confirmado o **Modelo de participação em atividades**, id 1, em Rascunho, com três perguntas e zero respostas. É um ponto de partida para configurar uma atividade; não representa um evento real publicado. Membros não o veem e recebem Acesso restrito ao tentar sua URL, a criação ou a gestão de respostas.
- Pré-visualização na biblioteca e nos anexos de formulários: PDF, DOCX, PPTX, imagens, MP3, MP4, TXT/CSV. Word/PowerPoint são lidos no navegador com bibliotecas locais. PDF usa PDF.js próprio, pois o iframe PDF nativo ficou vazio em Codex. Páginas/slides têm navegação e ampliação. Nenhum arquivo privado é enviado a um visualizador externo. DOC/PPT antigos precisam de cópia em DOCX/PPTX/PDF para novos uploads.

Zero pedidos individuais reais de oração importados. Não inferir membresia pelos grupos ou inventar eventos, participantes e motivos. A preparação anterior do diretório vazio foi corrigida: a fonte real já estava no projeto.

## Verificações da etapa de formulários — 27/11/2026

60 testes/314 asserções passaram; build Vite concluído; npm informou zero vulnerabilidades. Testes cobrem autorização, audiência, respostas duplicadas, validação de opções, prazo, privacidade dos arquivos e CSV. Compilação Blade passou na etapa dos formulários.

No Hostinger: criação/salvamento do modelo em rascunho; contas Admin/Membro; membro sem acesso a criação, rascunho e respostas; Word real id 42 renderizado; PowerPoint real id 7 com navegação de slides; PDF real id 2, nove páginas, imagem visível, próxima página e ampliação. Não confundir o estado ready com comprovação visual: a imagem final foi inspecionada.

As 55 apresentações originais foram carregadas e renderizadas em amostra do primeiro, meio e último slide: 165 amostras, zero exceções ou placeholders. Isso não equivale à inspeção visual de todos os slides.

Inspeção remota sem transbordamento horizontal em 1440/1024/768/730/390 px: Formulários, edição do modelo, novo pedido, diretório e Word. PDF também sem transbordamento em 1440/1024/768/390 px. Capturas de Formulários móvel, Word, PPTX e PDF inspecionadas. Viewport restaurado. Paginação antiga do diretório foi corrigida para quebrar linhas.

## Implantação e continuidade

Backup antes dos formulários: SHA256 `377277e244800444abb390bd1b32f1cef1c3e3df0b0a3598b19f3de6a604ee8d`. Segunda cópia antes de aplicar: hash idêntico. Migração 000004 executada na cópia recente; todas as tabelas anteriores comparadas e preservadas. Release `ibrsp-forms-20261127-212229.zip`, SHA256 `19a6af0f60ded8f3701f145bd8d2d3927cbf86744110ce14d035e2d01d0b14a5`. Ajuste final dos visores `ibrsp-preview-ui-20261127-214206.zip`, SHA256 `1c0cd59d5374a125db5202f74dcfe4abcc08f7bf8aaffbc4c68c19a2c5001ad5`, sem banco ou .env. Relatórios privados em `project-context/forms-20261127`.

**O banco desse ZIP principal antecede o modelo criado no navegador. Não reextraí-lo sobre o ambiente atual.** Próximas atualizações devem usar backup novo ou pacote somente de código. Preservar APP_KEY, senhas e arquivos. Extração Hostinger aplica imediatamente; timestamps ZIP UTC evitam Blade antigo.

Workspace original: `C:/Users/carlosgil/Desktop/Trabajo/Iglesia Sao Paulo/private_ibrsp`. Base local de desenvolvimento contém exemplos; não substitui a remota. Os originais XAMPP foram organizados em project-archive, com 114 arquivos conferidos. .env, bases, fotos, fontes e releases ficam fora de Git.

Carlos pediu enviar os cambios a GitHub. Repositório `carlosgilavilez/private_ibrsp` é público. A cópia original contém uma referência interna refs/codex/turn-diffs/checkpoints para objeto ausente, que bloqueou fetch. Foi preparada cópia Git limpa em `storage/app/private/git-publish-20261127`, preservando as referências originais. Destino da atualização: branch `codex/formularios-previsualizaciones`; consultar também o relatório privado de envio e confirmar o head remoto antes de retomar Git. Uma senha histórica foi retirada do seeder atual; o histórico público anterior não foi reescrito.

Após Carlos retomar com «continua», o workspace original foi alinhado ao commit b3d936b na branch codex/formularios-previsualizaciones por bundle, preservando as referências antigas e os arquivos de trabalho. A nota de pausa abaixo descreve o estado anterior à retomada. Retratos e interface móvel são alterações posteriores.

## Fontes, navegador e pendências

WhatsApp: IBR SP, EBD IBRSP e parte de Site IBRSP lidos parcialmente; não declarar histórico completo. Drive compartilhado Site IBRSP e documento Estrutura Inicial foram lidos em Codex com o Gmail pessoal. No Chrome autorizado, a conta batistareformadasp foi confirmada; encontrados Inscrição no evento, Formulário sem título e Atualização de cadastro. Inscrição no evento foi lido: ainda é modelo com datas/contatos de exemplo. Os dois outros formulários ainda não tiveram seus campos verificados. Fontes de ANDAPEF não são automaticamente formulários da igreja.

A conta da igreja não apareceu entre as contas do Google já abertas em Codex. A senha do .env foi aceita, mas Carlos não pôde concluir a verificação em dois passos; depois autorizou usar sua sessão existente de Chrome. A ferramenta foi interrompida durante a abertura de outro formulário. Não repetir login e notificações sem necessidade. A consulta pendente do Drive não bloqueia desenvolvimento e publicação independentes.

Preferir Codex; Chrome existente foi autorizado para esta consulta do Drive. Manter somente URLs em trabalho. Ao concluir a verificação remota, restou em Codex apenas a página Formulários, autenticada como administrador; painel Hostinger encerrado.

WordPress /membros/ ainda não foi alterado. Há trecho de botão de acesso em docs/wordpress-membros.html; iframe não é exigência e sua autenticação entre domínios não foi validada. SMTP, pedidos reais individuais, leitura dos outros formulários do Drive, integração WordPress e migração/testes MySQL em HostGator continuam pendentes. Não transferir funções/dados de Igreja Palma.

As quatro skills canônicas ficam em skills/ibrsp-*. Atualizar e sincronizar suas cópias pessoais ao concluir instruções reutilizáveis. Carlos pediu continuidade: concluir e verificar uma tarefa e seguir com as demais autorizadas; registrar bloqueios específicos e avançar nas partes independentes. Respeitar interrupções obrigatórias da ferramenta e retomar os pendentes no turno seguinte.

## Trabalho vigente — 28/11/2026

**Publicado: vista de membro do administrador.** «Ver como membro» aplica permissões de membro em consultas, rotas e arquivos, com aviso e «Voltar à administração», inclusive na página 403. Mantém conta, senha e papel reais; não representa outra pessoa. Proteções do último administrador usam o papel real. Pacote `ibrsp-member-view-20261128-132052.zip`, SHA256 `b39597291b879134e469d689b02b0452bfe50d0460521937ee84c4daf92fa005`, 942918 bytes, 20 arquivos, sem banco ou .env. O pacote 132039 é anterior ao build e não foi publicado. Retorno à administração e bloqueio de gestão/rascunhos foram verificados no servidor; inspeção móvel da nova faixa ainda pendente.

**Publicado e verificado:** menu/início separados em Orações e Participação em atividades; /atividades como endereço canônico, com compatibilidade GET e mutações autorizadas de /formularios. Orações conserva /oracao, com /oracao/imprimir e /oracao/pdf. Exportação inclui todos os pedidos visíveis do filtro, sem limitar à página; membro não recebe pedidos privados de outra pessoa e a prévia de membro do administrador respeita essa restrição. PDF A4 com fonte Unicode local, sem recursos externos; Dompdf 3.1.6. Cinza suave nos fundos/bordas, mantendo verdes e o degradê original.

75 testes/487 asserções e compilação Blade passaram; build Vite `app-DojNkfiy.css`. Dependências de produção preparadas em cópia privada sem desenvolvimento. Laravel atualizado a 12.74.0 e patches compatíveis; auditoria Composer final sem avisos de segurança ou pacotes abandonados. Amostra sintética de PDF longo com três páginas renderizadas e inspecionadas; PDF remoto vazio com logo também baixado, renderizado e inspecionado. Não inserir pedidos fictícios na base remota.

Release `ibrsp-prayers-activities-20261128-134537.zip`, SHA256 `86f247082c7fdf2e4cfca331c461b4fc1d6365998eadd34ccd604e72650f9dad`, 12952469 bytes, 6597 arquivos de código/build/vendor de produção. Extração confirmada no Hostinger; sem banco, .env ou arquivos particulares. CSS, cinza computado e degradê original conferidos. Na vista de membro do administrador, início/Orações/novo pedido/impressão/atividades/perfil medidos em 320/390/768/1440 px: 24 verificações sem transbordamento, ações pequenas ou campos de texto abaixo de 16 px. Imagem móvel de Orações inspecionada. Não equivale a teste em aparelho físico.

**Pop-ups e minimalismo — publicados e verificados:** Carlos pediu formulário de oração e inscrição em atividades em janela sobre fundo semitransparente e apresentação mais minimalista. Diálogo nativo compartilhado com foco, Escape, erros dentro da janela, campos conservados e envio multipart/JSON pelos mesmos controladores autorizados. Páginas normais preservadas sem JavaScript. Início com texto mais breve, cartões sem chamadas repetidas e sem salto decorativo. 79 testes/535 asserções e Blade passaram; depois dos textos de validação, os quatro testes de diálogo/48 asserções foram repetidos com sucesso. Build final `app-DJWF5dx6.css` e `app-D3IxkrBg.js` confirmado no servidor.

Ensaio de navegador em base privada sintética separada: pedido de oração enviado, categoria obrigatória validada sem perder texto, fechamento/Escape e reabertura conservaram os campos; inscrição com select/checkbox/observação e PDF enviada e recebida, com pré-visualização do anexo disponível somente no acesso autorizado. Não foram criados pedidos, atividades ou respostas de teste na base remota. Mensagens de oração agora usam nomes pt-BR dos campos. Corrigida a dupla rolagem do diálogo; só o corpo interno rola. Tab/Shift+Tab circulam entre os controles e Escape devolve o foco ao ativador.

No Hostinger, diálogo de oração medido em 320×844, 390×844, 768×1024, 1440×900 e 844×390: dentro da tela, sem transbordamento horizontal e controles de pelo menos 44 px. Backdrop `rgba(38,51,41,.58)`; captura móvel e início de escritorio inspecionados. Admin normal vê o modelo id 1 ainda Rascunho/zero respostas; o diálogo de consulta não oferece envio desse rascunho. Membro não vê modelo/criação, recebe 403 na URL direta e não tem o botão Ver como membro. Admin em vista de membro recebe 403 na criação e consegue voltar à administração. Links antigos redirecionam a /atividades com a consulta preservada. A validação vazia nativa do membro foi conferida sem salvar; audiência inicial somente liderança/autor.

Release final `ibrsp-portal-dialogs-20261128-140138.zip`, SHA256 `71fb167c04250f9ea406dcc4cabad11365ad152c4abac5cfedbd54d92d3b656b`, 1010191 bytes, 42 arquivos de código/ativos, sem banco, .env ou vendor. Extrairam-se após a release de dependências acima. O pacote 140039 foi substituído antes da publicação. O servidor local de QA foi encerrado; viewport restaurado. Inventário final de Codex: apenas a entrega em /dashboard, Admin em vista de membro; abas de teste/Hostinger fechadas. As antigas abas internas de erro já não aparecem no inventário atual.

**WhatsApp: decisão confirmada, conexão ainda não instalada.** Carlos escolheu publicar automaticamente os avisos detectados, sem etapa de rascunho, e funcionar mesmo com a computadora apagada. Plano Hostinger inspecionado: hospedagem gerenciada com 4 núcleos/4096 MB, suporte Node; a área VPS só oferece contratar/configurar, sem servidor ativo listado. A documentação oficial limita processos/bots permanentes nessa hospedagem gerenciada. Preparar proposta de leitor persistente em VPS/serviço compatível; uma rotina local Codex não satisfaz a condição. Grupos e mensagens precisam de procedência e deduplicação; não transformar motivos privados de oração em comunicados. A leitura anterior dos grupos foi parcial, não uma conexão contínua. Nenhuma compra de serviço novo foi autorizada.

Foi perguntado se Carlos tem outro servidor ou prefere avaliar um VPS novo. Referência pública consultada em 28/11: KVM 1 por US$155,76 antecipados/24 meses (equivalente a US$6,49/mês), renovação anunciada US$11,99/mês para o mesmo prazo. Não é cotação final do checkout nem autorização de compra; reconferir moeda/impostos/prazo antes de qualquer compromisso. Fontes e próximos critérios em docs/OPERACAO.md.

**Skills: obrigação permanente.** Carlos reafirmou «Actuliza siempre las skills» em 28/11. Atualizar estado depois de cada avanço importante/instrução, revisar as quatro skills, corrigir decisões substituídas e validar/sincronizar as modificadas, sem esperar outra solicitação. As quatro foram atualizadas com as decisões vigentes, validadas com quick_validate.py e sincronizadas para as cópias pessoais com SHA256 conferido, inclusive após os pedidos de pop-ups/minimalismo.

**GitHub desta etapa:** código e skills enviados na branch codex/formularios-previsualizaciones, commit `717c56aa2c2358e36f01f524de092c909a68fdde`, head remoto conferido. A revisão de 218 arquivos encontrou zero correspondências com segredos privados; nenhum banco, fonte, foto ou release foi versionado. O relatório privado `project-context/activities-20261128/git-publication.json` guarda também o head final de documentação e o resultado do alinhamento de metadados local, preservando arquivos e referências históricas.

## Pausa anterior solicitada por Carlos — 27/11/2026

Carlos pidió pausar para apagar el equipo. No continuar desarrollo, navegador, Git ni nuevas autenticaciones hasta que indique retomar. Formulários, Orações y los visores PDF/Word/PowerPoint ya están publicados y verificados en Hostinger. Las cuatro skills están sincronizadas y validadas. GitHub recibió el commit b3d936b84bb5b0907302ba4bb1df54909cab6242 en codex/formularios-previsualizaciones; el head remoto fue comprobado y la copia privada de publicación quedó limpia.

La alineación de rama/índice del workspace original NO se ejecutó: la revisión automática la rechazó al recibir la pausa, por modificar metadatos Git después de esa instrucción. Se preservaron las referencias originales. El workspace original sigue en main con sus cambios locales; la copia limpia privada contiene el commit publicado. Un bundle privado del commit quedó preparado. No repetir ni intentar eludir ese rechazo mientras siga vigente la pausa.

Al retomar: revisar los campos pendientes del Drive de la iglesia usando el Chrome existente autorizado; actualizar la procedencia conforme a lo efectivamente leído. Evaluar la alineación Git local y guardar esta nota de continuidad. El modelo de participación sigue en borrador y no se publicó ninguna actividad ficticia. La web temporal no depende de que esta laptop permanezca encendida.

## Retomada: paginação e retratos — 27/11/2026

Carlos retomou explicitamente o trabalho, pediu 40 fichas por página e, após enviar duas capturas, retratos maiores com rostos completos e escala visual mais uniforme, aproximando ou afastando cada foto. Pediu também atualizar as skills. Esta solicitação encerrou a pausa para esses ajustes; a consulta pendente do Drive e a organização Git não foram executadas nesta etapa.

**Publicado e verificado em https://diverse-lightsalmon-goose-67.hostingersite.com/membros:** paginação de 40 fichas, páginas com 40/40/18 registros (98 ao todo), e busca preservada ao navegar. Testada busca por `a`: 95 resultados, página 2 com 40 fichas e parâmetro conservado.

Retratos ampliados de 56 px circulares para marcos de 144 × 144 px com cantos arredondados. O alinhamento no topo cortava os rostos. `app/Support/MemberPortraits.php` lê a geometria privada de `storage/app/private/membros/portrait-framing.json`; a vista aplica aproximação/posição individual por CSS, sem alterar os 85 originais ou as suas associações. Fotos sem geometria aparecem completas; as 13 iniciais continuam. A imagem de grupo preserva todas as pessoas, sem inferir identidade. Todos os 85 enquadramentos foram inspecionados em folhas privadas; os casos das capturas de Carlos foram também inspecionados no navegador remoto.

Verificação remota autenticada como administrador: 35/35/15 fotografias com enquadramento nas três páginas. Inspeção em 1440/1024/768/390 px: zero transbordamento horizontal, marcos de 144 px, nomes quebrando linhas e colunas 3/2/2/1. Capturas de escritorio e móvel inspecionadas. As imagens usam carregamento adiado: marco vazio antes de terminar a requisição não foi aceito como verificação visual. Viewport restaurado; Hostinger encerrado e apenas o diretório permanece aberto em Codex.

24 testes do PortalAccessTest/127 asserções passaram; sintaxe PHP e compilação Blade passaram; build Vite concluído. PHPUnit precisou executar fora do isolamento Windows pelo problema já documentado de leitura de vendor/autoload.php. Depois da inspeção de escritorio, o tamanho inicial de 112 px foi ampliado para 144 px; o build final e a publicação correspondente foram conferidos no navegador.

Pacote final `ibrsp-member-portraits-20261128-021044.zip`, SHA256 `ed99917fca6b4f0d6e334912b993ca3072d08c5e722fb5047b3a6ad8c40a47ed`. O nome usa UTC; a execução ocorreu em 27/11 no fuso de Carlos. Contém apenas código, ativos e geometria privada dos retratos, sem .env, banco ou fotografias. Aplicado fora de public_html pelo File Manager; dados, APP_KEY, contas, formulários e originais preservados. Evidências e relatórios privados em `project-context/portraits-20261127`.

As quatro skills canônicas foram atualizadas, validadas com quick_validate.py e sincronizadas para as cópias pessoais com SHA256 conferido. Preferências registradas também em requisitos e estilos. As outras pendências documentadas (Drive, SMTP, WordPress, HostGator e alinhamento Git local) continuam pendentes.

## Interface móvel completa — 27/11/2026

Carlos pediu toda a aplicação elegante e amigável em telefone, com testes. **Publicado no domínio temporário:** acesso compacto sem foco automático; cartões do início em uma coluna com ícone lateral; filtros empilhados; títulos completos; áreas de toque adequadas; campos de texto de 16 px; opções de oração em uma coluna. Degradê e retratos de 144 px/40 fichas foram preservados.

Meu perfil deixou os estilos escuros herdados de Breeze e usa os mesmos painéis, botões e campos do portal. O diálogo de desativação tem identificação acessível e devolve o foco quando cancelado. Perguntas não se parte ao lado do botão de modelo. O visor PPTX tem altura compacta no telefone; PDF e Word mantêm visores privados.

**160 verificações remotas de geometria:** 22 rotas Admin × 4 larguras = 88; nove rotas Membro × 4 = 36; login/recuperação/redefinição × 4 = 12; três visores reais × 2 = 6; seis rotas comuns em horizontal/tableta/escritorio = 18. innerWidth medido: 320, 360, 390 e 430 px. Regressão em 844×390, 768×1024 e 1440×900. Zero transbordamento horizontal, botões principais medidos abaixo de 44 px ou campos de texto visíveis abaixo de 16 px. São viewports emulados em Codex; nenhum telefone físico/Safari foi usado.

Interações confirmadas: login/saída Admin e Membro; menu por toque e Enter; validação vazia sem criar pedidos; audiência inicial somente liderança; modelo/inclusão/movimentação/remoção de perguntas sem salvar; busca com resultado real; retrato carregado e inspecionado após o carregamento adiado; diálogo aberto/cancelado sem desativar conta. Membro não vê criação/rascunho/administração e recebe Acesso restrito em quatro URLs de liderança. Não foram alteradas senhas, enviados e-mails nem criadas respostas de teste no servidor.

Capturas de acesso, início, menu, criador, perfil, diálogo, diretório, restrição e visores inspecionadas. PDF id 2: página 2 de 9 e ampliação, imagem visível; PPTX id 7: slide 2 de 67 e ampliação; Word id 42: texto legível. Visores prontos e sem transbordamento em 320/390 px com conta Membro. Essas amostras não comprovam todos os documentos ou aparelhos físicos.

60 testes Laravel/314 asserções passaram; Blade/build Vite passaram; diff sem erros de espaços. Release final `ibrsp-mobile-ui-20261128-022437.zip`, SHA256 `bb6cbb8fa6a834647965681e450dff143be648240d5bc2f53b1afdc670e85630`, 956220 bytes. Nome em UTC; execução local 27/11. Extraída fora de public_html; CSS `app-1kadSLjT.css` confirmado. Inclui código/ativos e geometria de retratos já autorizada, sem banco, .env ou fotos. Contas, APP_KEY, arquivos e modelo existentes preservados. Relatórios privados em `project-context/mobile-20261127`.

Pendências anteriores preservadas: dois formulários do Drive da igreja, SMTP/recuperação efetiva, integração WordPress e migração/testes HostGator. A revisão móvel não depende delas. A recuperação continua avisando que o envio de e-mail ainda não está ativo.

As quatro skills foram atualizadas com os critérios móveis, validadas e sincronizadas com SHA256 conferido. Viewport restaurado; entrega aberta no início com conta Membro. Referências, Gmail vencido e painel Hostinger encerrados. Duas abas antigas de erro localhost restauradas pela ferramenta não puderam ser encerradas: o resolvedor bloqueia a página interna data: antes de fornecer seu controle, e a janela nativa não expôs esses controles. Limpeza dessas duas abas permanece pendente; não são a entrega.

## Nome do acesso genérico — 28/11/2026

Carlos apontou seu nome na conta de revisão e na autoria dos comunicados. A conta administradora genérica havia recebido indevidamente um nome pessoal. Corrigido no servidor pelo formulário Meu perfil para **Administrador IBRSP**, mantendo o mesmo e-mail, senha, papel e vínculos de autoria. A cabecera e os quatro comunicados exibem agora Administrador IBRSP; ausência do nome anterior nessa página confirmada por DOM e captura. Não foi substituído o autor por um texto fixo na vista: o nome vem da conta relacionada. Nenhuma ficha real do diretório foi editada pela interface.

Usar nomes genéricos nas contas genéricas de revisão, sem identificar Carlos como administrador da igreja ou autor pessoal do conteúdo importado. Manter a correção ao preparar migrações e nunca restaurar snapshots antigos sobre o banco vigente. A sessão de revisão em Codex ficou aberta em Comunicados como Administrador IBRSP. Senhas e dados privados permanecem fora da documentação e de Git.
