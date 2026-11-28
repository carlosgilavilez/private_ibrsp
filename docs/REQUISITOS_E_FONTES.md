# Requisitos e fontes

## Prioridade definida por Carlos

28/11/2026: acessos genéricos devem usar nomes genéricos. O administrador de revisão é Administrador IBRSP; não usar o nome pessoal de Carlos na conta nem atribuir-lhe pessoalmente os comunicados importados. Preservar os autores relacionados e os nomes reais do diretório.

27/11/2026: toda a aplicação deve ser elegante e amigável em telefone. Revisar e testar todos os módulos, com Admin/Membro, largura pequena e grande, sem transbordamentos, títulos comprimidos ou ações difíceis de tocar. Conservar o degradê e os retratos aprovados. Ver resultados e limites de emulação em docs/ESTILOS.md e docs/ESTADO_PROJETO.md.

Diretório, correção de 27/11/2026: carregar 40 fichas por página para reduzir a paginação; ampliar os retratos e uniformizar o enquadramento dos rostos, aproximando ou afastando cada imagem quando necessário. Preservar originais, associações verificadas e privacidade. Atualizar e sincronizar as skills correspondentes.

Área de membros de IBRSP em português, identidade coerente com a web, demonstração no hosting próprio com domínio temporário, transferência posterior a HostGator, manutenção de contexto por quatro skills: projeto, operação automatizada, atualização e inspeção de estilos.

Correções expressas de 27/11/2026: entregar em URL temporária Hostinger, não localhost; incorporar os conteúdos reais verificáveis dos grupos WhatsApp IBRSP dentro da área autenticada; reproduzir o degradê de fundo da web original. Carlos propôs https://reformadasp.org/membros/ como entrada no WordPress, possivelmente por iframe. A compatibilidade de autenticação ainda precisa ser comprovada. Não atribuir membresia ou permissões apenas pela participação em grupos.

## Evidência observada em 27/11/2026

| Fonte | Evidência | Uso no sistema |
| --- | --- | --- |
| https://reformadasp.org/ | Logo e verdes, branco e botão amarelo; EBD e culto; Confissão de 1689 e pregações | Identidade, biblioteca e contexto institucional |
| WhatsApp IBR SP | Somente administradores publicam; formulário de oração, audios, links de pregações e entrevistas | Comunicados, oração, acervo de pregações |
| Google Form IBRSP-REUNIÃO DE ORAÇÃO | Nome/local, por quem orar e múltiplos motivos | Campos de oração e escolha explícita de audiência |
| WhatsApp EBD IBRSP, descrição expandida | Materiais complementares dos estudos e link para todas as apresentações | Biblioteca por série e aula |
| Drive EBD | Pasta EBD IBRSP - Apresentações Compartilhadas, com Teologia Concisa - J.J. Packer | 61 arquivos originais importados e publicados no armazenamento privado |
| WhatsApp EBD, mensagens de outubro | Convite para lançamento de livro e compartilhamento de fotos/vídeos de retiro em outro grupo | Agenda e álbuns são propostas para avaliação |
| WhatsApp Site IBRSP | Colaboração com equipe de tecnologia | Não atribuir permissões com base apenas na participação no grupo |
| Documentos antigos copiados do XAMPP | Sem registro público, Admin/Líder/Membro, diretório só leitura para membros, contribuição própria, arquivos e downloads | Requisitos históricos a confrontar com as correções atuais de Carlos |

Não se copiam motivos reais de oração, listas de contatos ou fotos para documentação versionada. Carlos solicitou a incorporação de conteúdo real: foram publicados 61 arquivos EBD, cartaz histórico de oração de 24/11/2026, formulário original e links reais de pregações e entrevista. Procedência e hashes estão no inventário privado. Pedidos individuais e membros reais não foram inventados a partir de participantes dos grupos. Exemplos fictícios foram arquivados.

Identificadores das fontes não públicas ficam em `storage/app/private/project-context/fontes.md`, fora de Git. Não expor convites de grupos.

## Módulos propostos, ainda não assumidos como concluídos

Agenda de atividades, documentos institucionais com versões, álbuns de retiros, formação/cursos e candidatos a membros podem ser pertinentes. São propostas baseadas nas fontes disponíveis. Contabilidade, votações, libraria e outros módulos de Palma não se tornam automaticamente requisitos de IBRSP.

## Critérios de transferência

Laravel/PHP 8.2 ou superior compatível com composer.lock; banco MySQL/MariaDB no destino definitivo, extensões verificadas; documento raiz somente público; `.env`, vendor, arquivos privados e backups fora dele; chave estável por ambiente; credenciais e URLs ajustadas ao destino; backup e restauração verificáveis. O teste em SQLite não substitui o teste da instalação MySQL em HostGator.

## Instruções de 27/11/2026 — implementadas e verificadas

- Módulo principal **Formulários** publicado. O formulário e o acompanhamento de pedidos de oração ficam dentro dele. Liderança pode criar formulários de participação, cadastro e pesquisa. O modelo de participação está em rascunho; o Drive institucional foi revisado parcialmente e não comprova uma atividade real para publicar.
- Pré-visualização na biblioteca EBD e nos anexos de formulários, incluindo PDF, Word e PowerPoint, mantendo o acesso privado. PDF, Word e PowerPoint reais foram verificados no Hostinger.
- A imagem de Sustainable Bolivia enviada durante este trabalho pertencia a outro chat, conforme Carlos confirmou. Não aplicar aquele pedido de alinhamento a IBRSP nem alterar Sustainable Bolivia neste chat.
- Correção do diretório publicada e verificada no Hostinger: 98 fichas e 85 retratos associados pelos nomes dos arquivos ou pela estrutura explícita das linhas do Word. As fichas são independentes das contas de acesso; familiares com e-mail compartilhado e pessoa sem e-mail permanecem no diretório.
