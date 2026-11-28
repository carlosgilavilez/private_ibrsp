# IBRSP · Área de membros

Correção vigente de Carlos em 28/11/2026: separar em dois módulos principais, Orações (ícone de coração) e Participação em atividades. Formulários deixa de ser o módulo principal. Orações contém seu formulário, acompanhamento, impressão e PDF dos pedidos, sempre respeitando audiência. Atividades conserva formulários configuráveis e respostas privadas. Preservar privacidade de respostas e anexos. Onde houver arquivos, oferecer pré-visualização autenticada dentro do sistema, usando visores locais. Verde e degradê permanecem predominantes, com um pouco de cinza suave em fundos e bordas.

Carlos exige continuidade: terminar e verificar uma tarefa e seguir com as demais já autorizadas. Um bloqueio do Drive não bloqueia a implementação independente. Registrar a dependência concreta e o estado de cada tarefa. Respeitar interrupções obrigatórias das ferramentas e retomar pendentes no próximo turno. Preferir Codex; Chrome existente foi autorizado para a consulta do Drive da igreja. Contas abertas num navegador não comprovam login no outro.

Entrada: Carlos rejeitou o cartão central; conservar painel verde/logo à esquerda e formulário à direita, com menos texto. Ao alternar Admin/Membro, conservar a página do módulo, filtros, paginação e âncora; não redirecionar sempre ao início. Para telas exclusivas da administração, usar a vista permitida do módulo e preservar privacidade.

Este projeto pertence à Igreja Batista Reformada de São Paulo. A aplicação é Laravel 12/Blade e deve permanecer em português brasileiro. A web pública de referência é https://reformadasp.org/. Igreja Palma é somente uma referência: não compartilhar bases, documentos ou identidades entre as igrejas.

Antes de continuar, ler `docs/ESTADO_PROJETO.md`. Consultar `docs/REQUISITOS_E_FONTES.md` para o alcance e `docs/OPERACAO.md` para instalação e testes. As quatro skills canônicas estão em `skills/ibrsp-*`; suas cópias pessoais são instaladas por `scripts/install-skills.ps1`.

Preservar alterações locais e arquivos originais. Credenciais ficam em `.env` e nos arquivos privados de implantação. Nunca copiar valores de senhas para skills, documentação, commits ou relatórios. O repositório remoto foi encontrado público em 27/11/2026: não incluir diretórios de membros, fotos, bancos ou fontes particulares.

Carlos corrigiu o alcance em 27/11/2026: o ambiente de revisão deve estar na URL temporária do Hostinger, com conteúdo real verificado nos grupos WhatsApp IBRSP, e usar o degradê de fundo da web pública. Localhost é ferramenta de desenvolvimento, não entrega. A página https://reformadasp.org/membros/ é o ponto proposto de integração com WordPress; validar login e cookies antes de publicar um iframe.

Separar conteúdos reais dos exemplos. Antes de importar dados reais, preparar configuração sem `IBRSP_DEMO=true` e preservar a procedência em arquivo privado. Participantes de grupos não equivalem automaticamente a membros confirmados. Guardar arquivos privados em `storage/app/private` e servir por rotas autenticadas. Não criar registro público. Manter os papéis Admin, Líder e Membro e compatibilidade com nomes antigos até migrá-los de forma verificada.

O diretório já foi fornecido por Carlos: CSV `Diretorio_Membros_IBRSP_Completo.csv`, Word `DIRETRIO.docx` e retratos em `storage/app/private/project-archive/sources`. São 98 fichas, inclusive e-mails compartilhados e uma pessoa sem e-mail. Não declarar que falta essa fonte nem manter o diretório vazio por uma restrição inferida. A tabela `members` guarda fichas independentemente das contas `users`; importar o diretório não cria credenciais. Inventariar arquivos privados com `rg --files --hidden --no-ignore` no caminho específico, pois o Git os ignora.

Instrução permanente de Carlos em 28/11/2026: manter sempre atualizadas as skills, sem esperar novo pedido. Ao incorporar instruções ou concluir trabalho significativo, atualizar estado, evidências, pendências e decisões; revisar as quatro skills e validar/sincronizar as modificadas. Não declarar publicado, entregue por e-mail ou migrado sem verificar o resultado correspondente.

Navegador: Carlos exige manter abertas apenas as URLs em trabalho. Fechar páginas de referência já usadas, prévias substituídas, duplicadas e sessões vencidas assim que deixarem de ser necessárias; manter somente a entrega e os fluxos ativos.
