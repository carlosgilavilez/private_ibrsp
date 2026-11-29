# Identidade visual de IBRSP

## Correção vigente: cabeçalho móvel compacto — 29/11/2026

Carlos rejeitou a altura anterior de 191,6 px, apesar dos testes geométricos, e exigiu critério visual permanente. Uma fila branca com logo à esquerda, troca de vista visível e hambúrguer à direita. Altura de 69 px no início e 57 px após scroll; botão com alvo de 44 px e largura 88→78 px. Retorno à administração visível (104→94 px). Nome/perfil e Sair no painel flutuante com o degradado verde original e texto claro; Carlos rejeitou sua substituição por branco. O menu aberto não aumenta a altura da barra; Escape fecha e devolve foco. Desktop permanece em 82 px. Esta decisão substitui o cabeçalho móvel alto do histórico abaixo.

Publicado e verificado em 29/11: cabeçalho de 69→57 px em 390 px, alvo de 44 px, botão 88→78 px e degradado original computados no Hostinger. Inspeção local anterior em 320/390/430/600/660/700/768/1440 px sem transbordamento; capturas de início, scroll e menu inspecionadas. Escape fecha e devolve foco, e a troca de vista conserva o módulo. Em Membro, edição fica oculta e o retorno à administração continua visível. Editar dados abre o diálogo compartilhado, com foto autenticada e backdrop rgba(38,51,41,.58), dentro da tela em 320/390/768/1440 px. Transição de conteúdo de 180 ms nos seis módulos, sem camada de bloqueio, e preferência de movimento reduzido respeitada. Navegação normal e voltar/avançar verificados. Nenhuma ficha real foi salva nos ensaios remotos.

## Pedidos recebidos e primeiro cabeçalho fixo — histórico de 28/11/2026

Pedidos recebidos fica dentro de Orações, com acesso claro para liderança, filtros de busca/situação/compartilhamento e cartões com autor/data, pessoa, audiência e situação. Conteúdo completo em details nativo, ação de acompanhamento e impressão/PDF dos resultados. Grade de filtros em duas colunas intermediárias e uma em telefone; sem acrescentar outro módulo ao menu.

O cabeçalho branco usa position:sticky/top:0, acima do conteúdo, com sombra discreta. Inclui os controles de conta e, em telefone, logo e hambúrguer. ResizeObserver informa sua altura ao scroll-padding para as âncoras. Menu aberto tem rolagem própria e limite de min(40vh,320px). Ensaio local em 320/390/430/660/768/1024/1440 px: cabeçalho em top:0 após rolagem longa, sem transbordamento horizontal nem campos abaixo de 16 px. Em 660×390, menu aberto terminou em 365,75 px e permaneceu utilizável. Capturas do recebimento e menu móvel inspecionadas.

Publicado no Hostinger com CSS app-D93-QqG5.css e JS app-CowNW3wW.js. Recebidos e diretório medidos em 320/390/768/1440 px, sem transbordamento ou controles/campos pequenos. Cabeçalho do diretório em top:0 após scroll, com altura 191,6 px em móvel e 82 px em tableta/escritorio. Logo e menu operados após scroll como Admin/Membro em 390 px; captura móvel de Recebidos inspecionada. Viewports emulados, não aparelhos físicos. Estado real sem pedidos fictícios; evidências privadas em project-context/prayer-inbox-20261128.

## Lema e abertura do portal — 28/11/2026

Carlos corrigiu o lema: menos gótico para não destoar. Georgia em cursiva clássica e leve, de 20–24 px, espaçamento discreto de .035em e tom marfim, substitui a blackletter UnifrakturMaguntia. A fonte acompanha os títulos e o lema do menu, sem download de fonte adicional. O arquivo original anterior e sua licença foram preservados no arquivo privado de referências. A distribuição lateral e o cabeçalho compacto do telefone são preservados.

A cortina cobre a tela com duas metades do degradê original e abre lateralmente em 900 ms, apenas após autenticação bem-sucedida. O flash é consumido no primeiro layout privado; navegação normal e erros de senha não o ativam. Camada decorativa, sem foco ou bloqueio de controles; CSS a oculta no final mesmo sem JavaScript. A preferência por movimento reduzido suprime a animação. Não introduzir espera artificial, texto de carregamento ou efeitos nos outros módulos.

Correção tipográfica publicada e verificada no Hostinger: CSS app-CUwRmype.css, Georgia italic, 23,04 px em 1440 e 20 px em 1024/768; oculto em 390 px. As quatro larguras foram medidas sem transbordamento horizontal e a captura de escritorio foi inspecionada. Build Vite passou; nenhuma lógica de acesso foi alterada nesta correção. Evidências privadas em project-context/motto-soft-20261128.

A cortina foi verificada na etapa anterior em 390/1440 px, incluindo captura da abertura, ausência em login inválido/navegação/recarga e destino solicitado preservado. Regra de movimento reduzido conferida no CSS remoto; a preferência do sistema não foi emulada. Evidências dessa etapa em project-context/entry-motion-20261128.

A fonte visual é a web existente https://reformadasp.org/, lida no navegador em 27/11/2026. Não utilizar a identidade de Igreja Palma. O logo local está em `public/images/logo-ibrsp.png`; `public/images/icono.jpg` é o ícone existente.

| Papel | Cor |
| --- | --- |
| Verde escuro do sistema | #293D2B |
| Verde para ações | #43583D |
| Sálvia já usado no projeto | #7A8C73 |
| Fundo cinza suave | #F3F4F3 |
| Borda cinza | #DCDEDC |
| Superfície neutra | #E9ECE9 |
| Superfície | #FFFFFF |
| Destaque amarelo da web | #EFBF00 |
| Texto principal | #263329 |
| Texto secundário | #656D67 |

O site de origem tem títulos serifados e corpo Open Sans; a aplicação usa Georgia e Arial como fontes locais, sem CDN de terceiros. Esta é uma adaptação inicial para revisão de Carlos, não uma aprovação final do desenho.

Correção de Carlos em 28/11/2026: acrescentar um pouco de cinza por ser uma cor da igreja, mantendo o verde predominante. Tokens publicados e conferidos por CSS computado no Hostinger; degradê aprovado e painéis brancos preservados. Menu/início com dois módulos separados: Orações com coração e Participação em atividades. Faixa da vista de membro e impressão A4 conferidas, inclusive em larguras pequenas.

Nova preferência em 28/11: visual um pouco mais minimalista e formulários de oração/inscrição em pop-up sobre fundo semitransparente. Publicado: texto e chamadas dos cartões mais breves, saudação simplificada e sem salto decorativo. Diálogo branco com borda cinza e backdrop verde/cinza a 58%, leve desfoque, cabeçalho e fechar sempre acessíveis e rolagem interna única. Validação conserva os campos; Tab/Shift+Tab circulam no diálogo e Escape devolve o foco. Orações e inscrição com arquivo foram enviadas em base privada de ensaio, sem exemplos no servidor da igreja. Diálogo remoto aprovado em 320/390/768/1440 px e horizontal 844×390, com captura móvel e início de escritorio inspecionados. Esses são viewports emulados, não aparelhos físicos.

Correção vigente da entrada em 28/11, publicada e verificada: Carlos rejeitou o cartão central. Painel verde/logo à esquerda e formulário à direita, como na distribuição original, com menos texto e adornos. Uma frase de marca breve permanece em escritorio, sem parágrafo promocional ou boas-vindas duplicadas. Em telefone o cabeçalho tem só o logo compacto sobre o formulário. Degradê, labels, erros, recuperação, sessão, link institucional e aviso curto de revisão/dados fictícios preservados. Login/recuperação/redefinição medidos em 320/390/768/1440 px e horizontal 844×390, sem transbordamento ou controles pequenos; capturas inspecionadas. A versão central anterior é histórica e não representa aprovação de Carlos.

A alternância Admin/Membro mantém módulo, filtros, paginação e âncora. Conferido no diretório em 390 px com busca e página 2, e nos demais módulos comuns em 1440 px. Links de edição desaparecem no modo membro e reaparecem no mesmo contexto; vistas de gestão sem acesso para membros usam o destino permitido do módulo.

Correção de Carlos em 27/11/2026: usar o degradê de fundo da web pública. CSS computado observado na seção principal da home: `linear-gradient(104deg, rgb(84,92,61) 0%, rgba(97,122,74,.83) 37%, rgba(96,120,73,.66) 53%, rgba(92,111,69,.89) 74%, rgb(84,92,61) 100%)`. Token `--brand-gradient` aplicado localmente à marca do login, sidebar e cabeçalho de boas-vindas, sobre a base verde escura para conservar contraste de texto. Superfícies de leitura permanecem claras. Verificar build, publicação e resultado visual antes de marcar concluído.

A página https://reformadasp.org/membros/ usa Divi e atualmente exibe um formulário de contato com campos Email e Senha. Esse formulário não é o login de Laravel. Foi recomendado substituí-lo por uma apresentação com botão “Acessar área de membros” para o sistema completo, evitando dependência de cookies entre domínios em iframe. WordPress não foi alterado. Um futuro subdomínio membros.reformadasp.org depende de acesso ao domínio/hosting.

Tokens estão em `resources/css/app.css`. Layouts principais: `resources/views/layouts/app.blade.php` e `guest.blade.php`. Navegação: `layouts/portal-nav.blade.php`. Não criar CSS distinto em cada módulo sem necessidade.

Verificar 1440, 1024, 768 e 390 px, menu por teclado, foco visível, rótulos e erros, conteúdo longo em português, estado vazio, leitor de PDF e todas as ações por perfil. Em 700 px e abaixo, sidebar dá lugar a um menu nativo expansível. Corpo de 16 px; texto de apoio normalmente 14 px; metadados 12–13 px. Não usar fotos aleatórias como retratos de membros; sem correspondência comprovada, mostrar inicial local.

Corrigir o problema observado e verificar novamente a tela afetada. Registrar dimensão, rota e resultado em `ESTADO_PROJETO.md`; não afirmar inspeção responsive só porque existem media queries.

## Retratos do diretório — correção de 27/11/2026

Carlos pediu rostos maiores e escala mais uniforme, aproximando ou afastando cada imagem. O círculo de 56 px com alinhamento no topo cortava rostos nas fotografias verticais. O marco passa a ter 144 × 144 px com cantos arredondados, e o cabeçalho quebra linhas quando necessário. A geometria de cada retrato é privada, em `storage/app/private/membros/portrait-framing.json`; `App\Support\MemberPortraits` aplica posição e escala via CSS. Os 85 originais permanecem intactos, servidos pela rota autenticada existente. Fotos sem configuração usam contain, com imagem completa. Uma foto de grupo conserva todos os participantes: não inferir qual deles corresponde à ficha. A qualidade depende do original; não gerar rostos ou detalhes artificiais.

A paginação solicitada é de 40 fichas por página, publicada e verificada com 40/40/18 fichas. Os 85 enquadramentos foram inspecionados em folhas privadas. No Hostinger, os casos das capturas de Carlos foram conferidos visualmente em escritorio e móvel; o diretório passou sem transbordamento em 1440/1024/768/390 px. Marcos de 144 px confirmados, viewport restaurado. Consultar o estado para o pacote e as evidências.

Em 27/11/2026, o degradê foi publicado e confirmado por CSS computado no Hostinger; a mesma expressão aparece na sidebar e nas boas-vindas. Login e mensagem 403 também usam a identidade comum. O banner de revisão e a saudação genérica foram verificados após atualizar os templates Blade. O PDF real foi baixado pelo perfil de membro e seu hash coincide com o original. A inspeção completa das quatro larguras ainda deve ser registrada separadamente quando executada no remoto.

## Verificação de Formulários e arquivos em 27/11/2026

Na hierarquia então vigente, Formulários continha o cartão Orações. Essa disposição foi substituída pela correção de 28/11: módulos separados. O modelo de participação continua em rascunho e só aparece para liderança. Nenhum evento fictício foi anunciado.

No servidor, Formulários, edição do modelo, novo pedido, diretório e Word foram medidos em 1440, 1024, 768, 730 e 390 px: sem transbordamento horizontal. PDF foi medido em 1440, 1024, 768 e 390 px, também sem transbordamento. O viewport foi restaurado e as capturas móvel/Word/PPTX/PDF foram inspecionadas. Não extrapolar essas medidas para telas ainda não revisadas.

A paginação agora quebra os botões em linhas. hidden prevalece sobre o display da classe btn, para ocultar Tentar novamente quando a prévia está pronta. O PDF usa imagem por página com navegação e ampliação; uma imagem visível foi confirmada no navegador integrado, além do estado ready. Word preserva o estilo de leitura responsive do quadro e os originais continuam disponíveis.

## Aplicação amigável em telefone — 27/11/2026

Preferência de Carlos: toda a aplicação elegante e amigável em telefone, com testes. Conservar degradê, superfícies claras, foco visível e retratos aprovados. Meu perfil usa os componentes do portal, sem modo escuro automático herdado de Breeze. O diálogo tem identificação acessível e retorno de foco.

Até 700 px: conta legível, ações de 44 px, campos de texto de 16 px/48 px de altura, opções de oração em uma coluna, filtros empilhados e cabeçalhos/ações que quebram linhas. Até 480 px, cartões do início em uma coluna com ícone lateral. Acesso compacto sem abrir o teclado automaticamente. PPTX mede 240 px de altura em 320 px e 242 px em 390 px, evitando o vazio anterior e conservando navegação/zoom.

| Inspeção remota | Dimensões | Medidas aprovadas |
| --- | --- | --- |
| 22 rotas Admin | 320/360/390/430 × 844 | 88 |
| 9 rotas Membro | 320/360/390/430 × 844 | 36 |
| Login, recuperação e redefinição | 320/360/390/430 × 844 | 12 |
| PDF, PPTX e DOCX reais | 320/390 × 844 | 6 |
| Início, diretório, formulários, novo pedido, biblioteca, perfil | 844×390, 768×1024, 1440×900 | 18 |

Total: 160 medidas sem transbordamento horizontal, ações principais menores que 44 px ou campos de texto menores que 16 px. Viewport emulado em Codex, complementado por capturas e interações de menu, validação vazia, perguntas, busca, diálogo e restrições. Não equivale a aparelhos físicos ou à inspeção de todos os documentos. Nenhuma resposta fictícia foi criada no servidor.
