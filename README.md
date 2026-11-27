# IBRSP · Área de membros

Aplicação Laravel 12/Blade da Igreja Batista Reformada de São Paulo. Interface em português brasileiro, login fechado, comunicados, diretório, oração com audiência controlada e biblioteca de EBD/documentos/pregações/comunhão.

A primeira demonstração utiliza apenas dados fictícios em um endereço temporário de Hostinger. A instalação definitiva em HostGator depende da recuperação dos acessos e da verificação do destino. Site público da igreja: [reformadasp.org](https://reformadasp.org/).

- [Estado e continuidade](docs/ESTADO_PROJETO.md)
- [Requisitos e fontes](docs/REQUISITOS_E_FONTES.md)
- [Operação e implantação](docs/OPERACAO.md)
- [Identidade visual](docs/ESTILOS.md)

Na raiz: `php artisan ibrsp:diagnostico`, `php artisan test --compact`, `npm run build`. As skills de contexto, operação, atualização e estilos estão em `skills/ibrsp-*`; ler `AGENTS.md` antes de continuar.

Credenciais, bancos, fotos e fontes particulares ficam fora de Git, sob `.env` e `storage/app/private`. Os originais herdados de XAMPP estão preservados no arquivo privado com manifesto SHA256. Não usar dados reais na demonstração nem disponibilizar a raiz Laravel como pasta pública.

O envio SMTP real e a migração MySQL/HostGator precisam de verificação própria. O modo de demonstração usa `MAIL_MAILER=log`.
