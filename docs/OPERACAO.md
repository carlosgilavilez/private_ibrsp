# Operação e implantação

## Trabalho local

Editar dados do diretório aceita parcial autenticado por X-Portal-Dialog e atualização multipart/JSON nas mesmas rotas protegidas. A página HTML normal continua disponível; return_to é limitado a /membros para preservar filtros/página/ficha. Empacotadores de atividades e mobile incluem campos/diálogo e controlador, sem fonte de dados. Testes de imagem usam PNG mínimo sem depender de GD. Transição entre módulos é CSS de 180 ms, com navegação nativa e redução de movimento; não introduzir interceptador ou espera de navegação.

Gestão de oração: /oracao/recebidos e exportações /imprimir e /pdf exigem canManageContent efetivo; Membro e a vista Membro do Admin recebem 403. A consulta/exportação usa busca + situação + audiência e não inclui arquivados. Não há mudança de esquema. scripts/package-activities-update.py --code-only inclui controlador, rotas, vista received, relatório, alternância contextual e CSS/JS da cabecera sticky, sem banco, .env ou vendor. Exercitar formulários com base sintética isolada e verificar o estado real em Hostinger sem pedidos fictícios.

Na raiz do projeto:

```powershell
php artisan ibrsp:diagnostico
php artisan test --compact
npm run build
php artisan serve --host=127.0.0.1 --port=8001
```

O PHP de XAMPP está disponível no PATH. O isolamento de Windows desta sessão informa falsamente `is_readable=false` e `is_writable=false` em alguns caminhos: para PHPUnit e `composer install` de empacotamento, executar o mesmo comando fora do isolamento quando esse problema ocorrer. Não modificar vendor nem permissões do computador para contornar isso. O primeiro servidor isolado em 8000 não respondeu; a prévia fora dele em 8001 respondeu.

`scripts/bootstrap-local.php --demo` adiciona somente configuração ausente à cópia local e cria backups privados. Não executar esse script num servidor existente. Não sobrescrever `.env` ou gerar outra APP_KEY em uma instalação com dados.

`php artisan db:seed --class=DemoSeeder --force` cria apenas a demonstração: exige modo demo e administrador `@ibrsp.test`. Credenciais vêm de `.env`, não do código. Não redefinir senhas existentes ao repetir seeders.

## Organização e fontes

`scripts/organize-project.ps1` mostra um plano; com `-Apply`, move somente os originais herdados e cópias de código identificadas para `storage/app/private/project-archive`. Valida todos os caminhos dentro do workspace antes de mover. O manifesto contém hashes e permite rastrear o destino. O script é idempotente após a primeira organização.

Importação CSV:

```powershell
php artisan ibrsp:importar-membros 'caminho/arquivo.csv'
php artisan ibrsp:importar-membros 'caminho/arquivo.csv' --aplicar
```

A primeira forma apenas simula. A segunda cria fichas em `members`, sem criar contas `users`, senhas ou convites. E-mail vazio ou compartilhado é permitido; não excluir essas pessoas. `--atualizar` é necessário para alterar fichas existentes e arquivados não são reativados. `--fotos=carpeta` associa retratos por nome e `--fonte=texto` registra a origem. Planilhas Excel precisam de uma cópia CSV UTF-8. Dados reais são recusados com modo demo. A fonte de Carlos em `project-archive/sources` já foi aplicada: 98 pessoas/85 retratos; não reimportar indiscriminadamente sobre correções posteriores.

## Pacote para o endereço temporário

O empacotador é exclusivo para um banco de demonstração que contenha somente usuários `@ibrsp.test`:

```powershell
php scripts/package-release.php --url=https://dominio-temporario.hostingersite.com
```

O resultado é uma pasta privada de release. Em sua subpasta `ibrsp-app`, executar `composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader`. Essa cópia não contém as credenciais pessoais de Hostinger, Google ou Palma. Ela contém uma nova chave e credenciais próprias de demonstração em `.env`, com permissões para esse ambiente. `access-demo.json` fica ao lado para entrega privada a Carlos e não entra no ZIP.

Finalizar com `php scripts/package-release.php --finalize=caminho-da-release`. O ZIP contém:

```text
ibrsp-app/       Laravel, vendor, .env e banco exclusivamente fictício
public_html/     index.php adaptado, .htaccess, build e logo
```

Extrair na raiz **do domínio**, um nível acima de `public_html`. Não extrair o Laravel inteiro dentro de `public_html`; essa pasta deve conter só o conteúdo público do pacote. O `.env` de demonstração usa `IBRSP_PUBLIC_PATH=../public_html`. A aplicação também inclui uma regra de negação em `ibrsp-app/.htaccess` como proteção adicional. Não publicar o ZIP no diretório público.

Não incluir `bootstrap/cache/config.php` de Windows, pois contém caminhos e configuração específicos; arquivos de descoberta de pacotes são regenerados no destino. Não incluir sessões, logs ou cache local. Verificar login, módulos, assets e respostas sem autenticação no endereço HTTPS. `MAIL_MAILER=log` não comprova entrega de e-mail. PDF, DOCX e PPTX têm visor local por rotas autenticadas; imagem, MP3, MP4 e TXT/CSV também têm prévia. Os originais são preservados. Novos DOC/PPT antigos precisam ser convertidos para DOCX/PPTX/PDF. Restringir a rota de download não impede que um usuário salve conteúdo já visualizado no navegador.

## Futuro HostGator

Recuperar o acesso real antes de instalar. Usar `.env.production.example` como lista de configuração, preenchida de forma privada. Verificar PHP/extensões conforme composer.lock e MySQL/MariaDB. Criar banco, usuário restrito ao banco e chave nova somente se for instalação nova; em migração, preservar a chave e dados correspondentes. Preferir document root apontado para Laravel/public; se isso não for possível, usar a separação acima e revisar caminhos.

Antes de alterar um ambiente com dados, ter backup consistente de banco, `.env` e arquivos particulares. Executar `php artisan migrate --force`, nunca `migrate:fresh`. Configurar cache/rotas somente depois de acertar a configuração do destino. Testar os fluxos em MySQL, a restauração e a entrega SMTP. A demonstração SQLite não valida esses pontos do HostGator.

## Skills

Fontes em `skills/ibrsp-*`. Validar cada uma com `quick_validate.py` da skill-creator. O Python empacotado do Codex foi localizado pelo tool `load_workspace_dependencies`; foi necessário instalar PyYAML somente na pasta privada `storage/app/private/skill-validation/python`, usada em PYTHONPATH. Não versionar essa dependência temporária.

```powershell
.\scripts\install-skills.ps1 -Destination 'C:/Users/carlosgil/.codex/skills'
```

A sincronização copia somente as quatro skills IBRSP e confere SHA256. Carlos exige mantê-las sempre atualizadas: depois de instruções, correções ou avanços significativos, atualizar o estado, revisar as quatro skills e validar/sincronizar as modificadas, sem aguardar novo pedido. Resultados detalhados ficam no estado; as skills guardam instruções reutilizáveis.

## Instalação remota vigente e atualizações

A instalação em Hostinger já está funcional e contém conteúdo real. A base local de desenvolvimento e os snapshots antigos de releases não são a fonte atual de dados. Credenciais genéricas vigentes: arquivo privado `storage/app/private/project-context/access-review.json`; as senhas foram rotadas após criar os ZIPs antigos. Não repor uma base antiga nem uma APP_KEY antiga durante uma atualização.

No File Manager atual do Hostinger, carregar o ZIP fora de public_html, selecionar sua linha com o botão direito e usar **Extract to → Here, replacing existing files**. Essa extração entra em vigor imediatamente; não exige habilitar SSH. A carga de milhares de arquivos por pasta foi excessivamente lenta e foi abandonada. Se um menu não abrir pela automação DOM, inspecionar o estado e usar a ação nativa sobre a linha correta; não insistir sem verificar o resultado.

Para conteúdo real, preparar um inventário explícito de materiais autorizados e preservar binários em `ibrsp-app/storage/app/private/materiais`. O empacotador inicial de demo exclui storage e não serve para migrar automaticamente esses arquivos. A auditoria `php scripts/audit-release.php arquivo.zip --real-review` verifica modo review, senhas pessoais de serviços, diretório público e base correspondente; contatos institucionais em materiais reais não são tratados como vazamento de senha. A auditoria sem essa opção continua sendo exclusiva de demo.

Antes de alterar a base remota, baixar uma cópia consistente e comparar outra cópia imediatamente antes de aplicar; rebasear a atualização se houve alteração. Preservar backup e procedência fora de public_html e Git. O reconciliador privado `storage/app/private/project-context/prepare-real-review.php` foi específico da importação inicial; não é um importador incremental para repetir sobre a base atual.

O upload de vistas com datas antigas deixou Blade usando templates compilados anteriores. `scripts/package-view-update.py` prepara somente as cinco vistas de revisão com datas ZIP UTC explícitas. Foi executado e o resultado foi publicado e verificado. Para outras vistas, ajustar a lista explícita conforme o escopo. Esse ZIP não contém .env, banco ou materiais. Preferir o ciclo normal de limpar/compilar vistas quando houver CLI remoto disponível; não criar executores web públicos para isso.

`docs/wordpress-membros.html` é um trecho pronto para um módulo Código do Divi: botão de acesso para Laravel, sem capturar senhas na página pública. A aplicação WordPress desse trecho ainda depende da decisão de Carlos. O iframe foi uma sugestão inicial, não uma exigência; login em domínio diferente pode depender de cookies de terceiros.

No navegador, manter apenas as URLs em uso e a entrega. Fechar referências, sessões vencidas, duplicatas e a prévia local quando substituída pela URL temporal.


## Formulários e visores publicados

Correção de 28/11: Orações e Participação em atividades são módulos principais separados. A estrutura anterior Formulários → Orações fica apenas como histórico. Os modelos CommunityForm, FormResponse e FormAttachment e a migração 000004 não substituem pedidos de oração existentes. /atividades é o caminho canônico novo, com compatibilidade de /formularios. Formulários com respostas preservam seu esquema; os anexos de respostas não pertencem à biblioteca pública da comunidade. Testar autor, outro membro e liderança para páginas, binários, download e CSV.

Orações: /oracao/imprimir e /oracao/pdf usam a mesma consulta de audiência e estado da lista, incluindo todos os resultados do filtro. O administrador em vista de membro também segue essa audiência. Dompdf gera PDF no servidor com fonte Unicode local e sem recursos remotos; temporários/font cache em storage/app/private/pdf-temp. Conferir uma amostra sintética longa renderizada e o PDF remoto sem inserir pedidos fictícios. Ao atualizar vendor, usar composer.lock e instalação de produção sem --dev em cópia privada, sem carregar banco ou .env. Não reaplicar snapshots antigos.

Pop-ups: resources/js/portal-forms.js monta o diálogo nativo compartilhado. GET com X-Portal-Dialog: 1 retorna fragmentos Blade depois da autorização normal; POST multipart com Accept: application/json usa as mesmas validações e devolve o destino confirmado. 422 conserva os campos e exibe erros dentro da janela; 401/419 pede novo acesso, sem reenviar automaticamente. Páginas sem JavaScript continuam funcionais. Partial fields/participation evita duplicar as regras de formulário. Testar envio com arquivo e privacidade em base sintética separada, nunca em uma atividade fictícia no servidor real.

Alternância de vista: formulários data-member-view-switch em app.blade.php e 403 enviam return_to, inicialmente o URI do servidor. app.js atualiza pathname, consulta e fragmento no submit. MemberViewController altera só a preferência de sessão e resolve um destino local com as novas permissões efetivas; validar o destino, não confiar em URL enviada pelo cliente. Páginas comuns conservam a URL; edição/rascunho/respostas privadas usam o destino permitido do módulo. Usuários remete ao perfil próprio em modo membro. O 403 conserva sua URL para o retorno administrativo. Empacotar controlador, layouts/403, app.js e build juntos; o pacote de entrada isolado não inclui essa funcionalidade.

scripts/package-activities-update.py inclui código/build e, por padrão, vendor de produção preparado em storage/app/private/activities-pdf-runtime, com lock/auditoria conferidos. Depois de instalar essas dependências, --code-only publica somente código/ativos. Ambos excluem banco, .env e fontes privadas; o parcial não substitui a atualização inicial de vendor. Arquivos Blade recebem datas ZIP UTC. Ver o estado para a ordem e os hashes efetivamente publicados.

PDF.js usa um worker .mjs publicado no build; public/.htaccess inclui o tipo JavaScript. Todos os renderizadores são instalados por npm ci e compilados com npm run build. O visor busca somente a rota privada do próprio sistema. O quadro sem scripts conserva CSP, bloqueia recursos externos e mostra o PDF como imagem renderizada no cliente. docx-preview recebe contêiner próprio para estilos, sem apagar a cabecera do iframe.

scripts/package-frontend-update.py gera pacote de código/ativos sem banco e sem .env, com timestamps UTC. Inclui os avisos de licenças dos visores. É o pacote adequado para ajustes visuais depois da criação de formulários no servidor. O pacote inicial ibrsp-forms inclui snapshot anterior ao modelo id 1: nunca reaplicar seu banco sobre a base corrente.

scripts/package-mobile-update.py inclui a lista explícita de componentes, perfil, acesso, criador, diretório, build e geometria privada dos retratos já aprovados. Não inclui banco, .env ou fotos. Para mudanças móveis, construir os ativos, compilar Blade, empacotar e conferir o CSS novo no servidor. Testar 320/360/390/430 px medindo innerWidth real; o viewport pode afetar outra aba selecionada. Restaurar o viewport ao terminar. Não usar o pacote antigo de retratos para substituir o build móvel posterior.

Com --entry-only, esse script gera ibrsp-entry-ui com os layouts guest/app, vista login, controlador de sessão, CSS/JS, avisos e build; não inclui geometria de retratos, banco ou .env. Fontes/licenças são incluídas quando existirem; o lema vigente usa Georgia do sistema. A entrada mantém a distribuição lateral. O layout guest é compartilhado por login, recuperação, redefinição e 403; conferir as superfícies afetadas e entradas Admin/Membro depois de publicar. A cortina usa flash apenas após autenticação válida e não pode mudar o destino solicitado ou repetir em navegação/recarga. Manter senha, CSRF e preenchimento automático; não disparar recuperação real com MAIL_MAILER=log.

O Git copiado de XAMPP apresentou bad object numa referência interna de checkpoints do Codex. A cópia limpa de publicação foi preparada no caminho privado documentado no estado. Não publicar storage/app/private nem alterar referências históricas sem avaliar o contexto. Carlos autorizou enviar as alterações a GitHub; manter senhas e fontes da igreja fora da publicação.

## Conexão permanente de WhatsApp — pendente

Carlos escolheu publicação automática dos avisos do grupo autorizado e funcionamento com a computadora apagada. A sessão manual em Codex/Chrome não é o leitor permanente. No painel consultado em 28/11, não há VPS ativo listado. O hosting gerenciado tem 4 GB/4 núcleos e Node, mas a [documentação oficial dos limites Node](https://www.hostinger.com/support/hostinger-node-js-limits-for-web-and-cloud-plans/) não oferece bots/filas permanentes, Docker ou portas próprias; avaliar um VPS ou serviço compatível.

A [oferta pública de VPS](https://www.hostinger.com/vps-hosting) consultada em 28/11 mostra KVM 1, 1 vCPU/4 GB, por US$155,76 antecipados para 24 meses, renovação anunciada de US$11,99/mês no mesmo prazo. É referência para decisão, não checkout ou compromisso; confirmar condições/moeda/impostos. Nenhuma compra foi realizada ou autorizada nesta etapa.

A [API oficial de grupos WhatsApp](https://developers.facebook.com/documentation/business-messaging/whatsapp/groups/) exige elegibilidade e tem limites; não assumir que fornece leitura de um grupo existente da igreja. Antes de vincular qualquer conector, comprovar compatibilidade, autorização da conta e grupo e requisitos de sessão. Guardar IDs/credenciais no privado, aceitar só o grupo autorizado, deduplicar por ID de mensagem e conservar origem/data/alterações. Não enviar mensagens ao grupo nem publicar conversas pessoais ou motivos reservados. Só declarar ativo depois de receber um aviso real, confirmar publicação única e verificar recuperação/reinício do servidor sem a laptop.

### Proposta de serviço separado — pesquisada em 28/11, não aprovada/instalada

Carlos perguntou como construir um sistema à parte ligado à sua conta WhatsApp e ao portal. Arquitetura proposta: grupo autorizado → ponte WhatsApp em VPS → receptor HTTPS autenticado no Laravel existente → Comunicado privado publicado automaticamente. O portal continua no hosting atual; a ponte tem sessão/armazenamento persistentes, reinício automático e estado da conexão. Não precisa de n8n para uma integração direta com Laravel.

[WAHA](https://waha.devlike.pro/docs/overview/introduction/) é um candidato autoalojado. Sua [instalação inicial](https://waha.devlike.pro/docs/overview/quick-start/) usa Docker e QR, mas o próprio guia distingue teste de instalação segura para produção. A [recepção por webhooks](https://waha.devlike.pro/docs/how-to/receive-messages/) suporta texto/medias e eventos de criação; message.any inclui mensagens da própria conta. O ID de grupo permite limitar a origem antes de enviar dados ao portal. Não copiar payloads/arquivos de outros chats; não fornecer URLs privadas a serviços de teste externos.

É um cliente não oficial: o aviso do projeto diz que não há garantia contra bloqueio pelo WhatsApp. Essa consequência exige decisão informada antes de vincular a conta. Preferir avaliar uma conta dedicada da igreja para evitar vincular conversas pessoais; isso não elimina o risco do cliente não oficial. Compra, criação de conta e ampliação de acesso não estão autorizadas por esta pergunta de Carlos.

O [dimensionamento recomendado pelo WAHA](https://waha.devlike.pro/docs/overview/faq/) é pelo menos 2 CPU/4 GB mesmo para uma sessão. Assim, a referência anterior de KVM 1 (1 CPU) não deve ser apresentada como recomendação dimensionada para WAHA. A [oferta Hostinger consultada em 28/11](https://www.hostinger.com/vps-hosting) anuncia KVM 2, 2 vCPU/8 GB, US$210,96 antecipados/24 meses (equivalente US$8,79/mês), renovação US$14,99/mês no mesmo prazo. Conferir condições finais/moeda/impostos; nenhuma compra feita.

A API oficial Meta de grupos exige Official Business Account, limita a oito participantes e não está disponível para números do aplicativo WhatsApp Business. Não afirmar que a integração oficial lê o grupo atual da igreja. Fontes consultadas demonstram recursos de fornecedores; não equivalem à compatibilidade comprovada com a conta/grupo de Carlos. Faltam escolher infraestrutura/conector, vincular a sessão e testar recepção, publicação única, anexos e reconexão.
