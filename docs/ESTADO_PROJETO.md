# Estado de IBRSP

Atualizado em 27/11/2026. Responsável: Carlos Gil. Laravel 12/Blade, interface pt-BR.

## Entrega comprovada

Aplicação em https://diverse-lightsalmon-goose-67.hostingersite.com/login. Módulo novo em https://diverse-lightsalmon-goose-67.hostingersite.com/formularios. Login de administrador e membro novamente verificados. Localhost não é entrega.

Hostinger próprio de Carlos, domínio temporário `/domains/diverse-lightsalmon-goose-67.hostingersite.com`. Aplicação, .env, SQLite e arquivos privados em `ibrsp-app`, fora de `public_html`. PHP/SQLite remotos funcionam; SSH não foi habilitado. APP_KEY e contas existentes foram preservadas. APP_DEBUG=false, IBRSP_DEMO=false, IBRSP_REVIEW=true, sessões em arquivo, MAIL_MAILER=log. Recuperação por e-mail e entrega SMTP continuam pendentes.

Os acessos genéricos vigentes estão no .env local, em IBRSP_REVIEW_URL, IBRSP_ADMIN_EMAIL, IBRSP_ADMIN_PASSWORD, IBRSP_MEMBER_EMAIL e IBRSP_MEMBER_PASSWORD, com cópia privada em `storage/app/private/project-context/access-review.json`. As contas de revisão ficam fora do diretório. Não copiar senhas para Git, skills ou documentação, nem restaurar snapshots antigos sobre a base atual.

## Conteúdo e módulos

- Diretório com 98 fichas reais e 85 retratos, fonte original de julho de 2025 já fornecida por Carlos: CSV, Word e fotos em `storage/app/private/project-archive/sources`. Todos os sete campos de cada ficha e os hashes dos retratos foram conferidos. E-mails compartilhados e uma pessoa sem e-mail foram preservados. Treze fichas sem retrato identificado usam iniciais. A tabela members é independente de users; importar fichas não cria contas.
- Biblioteca com 66 registros ativos: 61 arquivos originais de EBD (55 PPTX, cinco PDF e um DOCX), cartaz histórico de oração de 24/11/2026, formulário original e links reais de pregações/entrevista. Arquivos privados no servidor. Procedência e hashes em `project-context/source-20261127`. Quatro comunicados reais publicados. Exemplos anteriores arquivados; cinco contas Exemplo arquivadas.
- **Formulários publicado:** substitui Oração no menu principal e no cartão do início. **Orações fica dentro de Formulários**, com envio e acompanhamento dos pedidos; URLs /oracao preservadas, breadcrumb e menu ativo indicam a hierarquia. Audiência continua membros ou somente liderança/autor.
- Liderança cria formulários de participação, cadastro, pesquisa ou outros. Perguntas curtas/longas, uma ou várias opções, número, data e arquivo; campos obrigatórios, prazo, rascunho/aberto/encerrado, arquivos de apoio, respostas e CSV privado. Uma resposta por conta; perguntas com respostas são preservadas. Respostas e anexos são vistos pelo autor e pela liderança. Arquivar preserva registros e binários.
- No servidor foi criado e confirmado o **Modelo de participação em atividades**, id 1, em Rascunho, com três perguntas e zero respostas. É um ponto de partida para configurar uma atividade; não representa um evento real publicado. Membros não o veem e recebem Acesso restrito ao tentar sua URL, a criação ou a gestão de respostas.
- Pré-visualização na biblioteca e nos anexos de formulários: PDF, DOCX, PPTX, imagens, MP3, MP4, TXT/CSV. Word/PowerPoint são lidos no navegador com bibliotecas locais. PDF usa PDF.js próprio, pois o iframe PDF nativo ficou vazio em Codex. Páginas/slides têm navegação e ampliação. Nenhum arquivo privado é enviado a um visualizador externo. DOC/PPT antigos precisam de cópia em DOCX/PPTX/PDF para novos uploads.

Zero pedidos individuais reais de oração importados. Não inferir membresia pelos grupos ou inventar eventos, participantes e motivos. A preparação anterior do diretório vazio foi corrigida: a fonte real já estava no projeto.

## Verificações desta etapa

60 testes/314 asserções passaram; build Vite concluído; npm informou zero vulnerabilidades. Testes cobrem autorização, audiência, respostas duplicadas, validação de opções, prazo, privacidade dos arquivos e CSV. Compilação Blade passou na etapa dos formulários.

No Hostinger: criação/salvamento do modelo em rascunho; contas Admin/Membro; membro sem acesso a criação, rascunho e respostas; Word real id 42 renderizado; PowerPoint real id 7 com navegação de slides; PDF real id 2, nove páginas, imagem visível, próxima página e ampliação. Não confundir o estado ready com comprovação visual: a imagem final foi inspecionada.

As 55 apresentações originais foram carregadas e renderizadas em amostra do primeiro, meio e último slide: 165 amostras, zero exceções ou placeholders. Isso não equivale à inspeção visual de todos os slides.

Inspeção remota sem transbordamento horizontal em 1440/1024/768/730/390 px: Formulários, edição do modelo, novo pedido, diretório e Word. PDF também sem transbordamento em 1440/1024/768/390 px. Capturas de Formulários móvel, Word, PPTX e PDF inspecionadas. Viewport restaurado. Paginação antiga do diretório foi corrigida para quebrar linhas.

## Implantação e continuidade

Backup antes dos formulários: SHA256 `377277e244800444abb390bd1b32f1cef1c3e3df0b0a3598b19f3de6a604ee8d`. Segunda cópia antes de aplicar: hash idêntico. Migração 000004 executada na cópia recente; todas as tabelas anteriores comparadas e preservadas. Release `ibrsp-forms-20261127-212229.zip`, SHA256 `19a6af0f60ded8f3701f145bd8d2d3927cbf86744110ce14d035e2d01d0b14a5`. Ajuste final dos visores `ibrsp-preview-ui-20261127-214206.zip`, SHA256 `1c0cd59d5374a125db5202f74dcfe4abcc08f7bf8aaffbc4c68c19a2c5001ad5`, sem banco ou .env. Relatórios privados em `project-context/forms-20261127`.

**O banco desse ZIP principal antecede o modelo criado no navegador. Não reextraí-lo sobre o ambiente atual.** Próximas atualizações devem usar backup novo ou pacote somente de código. Preservar APP_KEY, senhas e arquivos. Extração Hostinger aplica imediatamente; timestamps ZIP UTC evitam Blade antigo.

Workspace original: `C:/Users/carlosgil/Desktop/Trabajo/Iglesia Sao Paulo/private_ibrsp`. Base local de desenvolvimento contém exemplos; não substitui a remota. Os originais XAMPP foram organizados em project-archive, com 114 arquivos conferidos. .env, bases, fotos, fontes e releases ficam fora de Git.

Carlos pediu enviar os cambios a GitHub. Repositório `carlosgilavilez/private_ibrsp` é público. A cópia original contém uma referência interna refs/codex/turn-diffs/checkpoints para objeto ausente, que bloqueou fetch. Foi preparada cópia Git limpa em `storage/app/private/git-publish-20261127`, preservando as referências originais. Destino da atualização: branch `codex/formularios-previsualizaciones`; consultar também o relatório privado de envio e confirmar o head remoto antes de retomar Git. Uma senha histórica foi retirada do seeder atual; o histórico público anterior não foi reescrito.

## Fontes, navegador e pendências

WhatsApp: IBR SP, EBD IBRSP e parte de Site IBRSP lidos parcialmente; não declarar histórico completo. Drive compartilhado Site IBRSP e documento Estrutura Inicial foram lidos em Codex com o Gmail pessoal. No Chrome autorizado, a conta batistareformadasp foi confirmada; encontrados Inscrição no evento, Formulário sem título e Atualização de cadastro. Inscrição no evento foi lido: ainda é modelo com datas/contatos de exemplo. Os dois outros formulários ainda não tiveram seus campos verificados. Fontes de ANDAPEF não são automaticamente formulários da igreja.

A conta da igreja não apareceu entre as contas do Google já abertas em Codex. A senha do .env foi aceita, mas Carlos não pôde concluir a verificação em dois passos; depois autorizou usar sua sessão existente de Chrome. A ferramenta foi interrompida durante a abertura de outro formulário. Não repetir login e notificações sem necessidade. A consulta pendente do Drive não bloqueia desenvolvimento e publicação independentes.

Preferir Codex; Chrome existente foi autorizado para esta consulta do Drive. Manter somente URLs em trabalho. Ao concluir a verificação remota, restou em Codex apenas a página Formulários, autenticada como administrador; painel Hostinger encerrado.

WordPress /membros/ ainda não foi alterado. Há trecho de botão de acesso em docs/wordpress-membros.html; iframe não é exigência e sua autenticação entre domínios não foi validada. SMTP, pedidos reais individuais, leitura dos outros formulários do Drive, integração WordPress e migração/testes MySQL em HostGator continuam pendentes. Não transferir funções/dados de Igreja Palma.

As quatro skills canônicas ficam em skills/ibrsp-*. Atualizar e sincronizar suas cópias pessoais ao concluir instruções reutilizáveis. Carlos pediu continuidade: concluir e verificar uma tarefa e seguir com as demais autorizadas; registrar bloqueios específicos e avançar nas partes independentes. Respeitar interrupções obrigatórias da ferramenta e retomar os pendentes no turno seguinte.
