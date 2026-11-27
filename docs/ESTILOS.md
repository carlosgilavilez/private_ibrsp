# Identidade visual de IBRSP

A fonte visual é a web existente https://reformadasp.org/, lida no navegador em 27/11/2026. Não utilizar a identidade de Igreja Palma. O logo local está em `public/images/logo-ibrsp.png`; `public/images/icono.jpg` é o ícone existente.

| Papel | Cor |
| --- | --- |
| Verde escuro do sistema | #293D2B |
| Verde para ações | #43583D |
| Sálvia já usado no projeto | #7A8C73 |
| Fundo suave | #F6F8F4 |
| Superfície | #FFFFFF |
| Destaque amarelo da web | #EFBF00 |
| Texto principal | #263329 |
| Texto secundário | #627064 |

O site de origem tem títulos serifados e corpo Open Sans; a aplicação usa Georgia e Arial como fontes locais, sem CDN de terceiros. Esta é uma adaptação inicial para revisão de Carlos, não uma aprovação final do desenho.

Correção de Carlos em 27/11/2026: usar o degradê de fundo da web pública. CSS computado observado na seção principal da home: `linear-gradient(104deg, rgb(84,92,61) 0%, rgba(97,122,74,.83) 37%, rgba(96,120,73,.66) 53%, rgba(92,111,69,.89) 74%, rgb(84,92,61) 100%)`. Token `--brand-gradient` aplicado localmente à marca do login, sidebar e cabeçalho de boas-vindas, sobre a base verde escura para conservar contraste de texto. Superfícies de leitura permanecem claras. Verificar build, publicação e resultado visual antes de marcar concluído.

A página https://reformadasp.org/membros/ usa Divi e atualmente exibe um formulário de contato com campos Email e Senha. Esse formulário não é o login de Laravel. Foi recomendado substituí-lo por uma apresentação com botão “Acessar área de membros” para o sistema completo, evitando dependência de cookies entre domínios em iframe. WordPress não foi alterado. Um futuro subdomínio membros.reformadasp.org depende de acesso ao domínio/hosting.

Tokens estão em `resources/css/app.css`. Layouts principais: `resources/views/layouts/app.blade.php` e `guest.blade.php`. Navegação: `layouts/portal-nav.blade.php`. Não criar CSS distinto em cada módulo sem necessidade.

Verificar 1440, 1024, 768 e 390 px, menu por teclado, foco visível, rótulos e erros, conteúdo longo em português, estado vazio, leitor de PDF e todas as ações por perfil. Em 700 px e abaixo, sidebar dá lugar a um menu nativo expansível. Corpo de 16 px; texto de apoio normalmente 14 px; metadados 12–13 px. Não usar fotos aleatórias como retratos de membros; sem correspondência comprovada, mostrar inicial local.

Corrigir o problema observado e verificar novamente a tela afetada. Registrar dimensão, rota e resultado em `ESTADO_PROJETO.md`; não afirmar inspeção responsive só porque existem media queries.

Em 27/11/2026, o degradê foi publicado e confirmado por CSS computado no Hostinger; a mesma expressão aparece na sidebar e nas boas-vindas. Login e mensagem 403 também usam a identidade comum. O banner de revisão e a saudação genérica foram verificados após atualizar os templates Blade. O PDF real foi baixado pelo perfil de membro e seu hash coincide com o original. A inspeção completa das quatro larguras ainda deve ser registrada separadamente quando executada no remoto.

## Verificação de Formulários e arquivos em 27/11/2026

Formulários contém o cartão Orações; o modelo de participação é identificado como rascunho e só aparece para liderança. Menu ativo e breadcrumb conservam a hierarquia. Nenhum evento fictício foi anunciado.

No servidor, Formulários, edição do modelo, novo pedido, diretório e Word foram medidos em 1440, 1024, 768, 730 e 390 px: sem transbordamento horizontal. PDF foi medido em 1440, 1024, 768 e 390 px, também sem transbordamento. O viewport foi restaurado e as capturas móvel/Word/PPTX/PDF foram inspecionadas. Não extrapolar essas medidas para telas ainda não revisadas.

A paginação agora quebra os botões em linhas. hidden prevalece sobre o display da classe btn, para ocultar Tentar novamente quando a prévia está pronta. O PDF usa imagem por página com navegação e ampliação; uma imagem visível foi confirmada no navegador integrado, além do estado ready. Word preserva o estilo de leitura responsive do quadro e os originais continuam disponíveis.
