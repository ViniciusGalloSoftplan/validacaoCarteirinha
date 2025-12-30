# Validação de Carteirinhas (TEA / Fibromialgia)

Aplicação PHP em arquitetura MVC, com DAO, Bootstrap e Composer, para validação de carteirinhas (por tipo, número e código validador) e exibição de PDF.

## Requisitos

- PHP 8+
- MySQL/MariaDB
- Composer
- Servidor web (Apache recomendado, com `mod_rewrite` habilitado)

## Instalação (ambiente local)

1. Clone o repositório:
   ```bash
   git clone https://github.com/SEU-USUARIO/validacaoCarteirinha.git
   cd validacaoCarteirinha
   ```
2. Instale as dependências PHP:
   ```bash
   composer install
   ```
3. Configure o banco de dados:
   - Importe o arquivo `database.sql` no seu MySQL/MariaDB.
   - Ajuste as credenciais de conexão no arquivo de configuração apropriado (por exemplo `app/Config/config.php` ou `.env`, conforme seu setup).
4. Configure o host local (Apache ou servidor embutido do PHP):
   - **Apache/XAMPP**: aponte o DocumentRoot para a pasta `public/` deste projeto.
   - **Servidor embutido do PHP (desenvolvimento)**:
     ```bash
     php -S localhost:8000 -t public
     ```
5. Acesse no navegador:
   ```
   http://localhost:8000
   ```

## Rotas principais

Com o novo roteador (`App\Core\Router`), as principais rotas são:

- `GET /` ou `/home` ou `/validacao` → formulário de validação
- `POST /consultar` → processamento da validação
- `GET /validacao/pdf/{tipo}/{id}` → exibição do PDF
- `GET /validacao/{tipo}/{id}/pdf` → rota alternativa para exibição do PDF

As rotas são definidas centralmente em `app/routes.php`.

## Estrutura do projeto

- `public/index.php`: ponto de entrada único da aplicação (front controller) e inicialização do roteador.
- `app/bootstrap.php`: bootstrap da aplicação (sessão, timezone, logging, helpers, autoload customizado).
- `app/routes.php`: definição de rotas da aplicação usando `App\Core\Router`.
- `app/Core/Router.php`: classe de roteamento responsável por despachar as requisições.
- `app/Controllers/*`: controladores (ex.: `ValidacaoController`).
- `app/DAO/CarteirinhaDAO.php`: acesso a dados via PDO.
- `app/Models/Carteirinha.php`: modelo de domínio.
- `app/Views/*`: views com Bootstrap (formulário, loader, resultado).
- `database.sql`: schema e dados de exemplo.

## Deploy (ex.: Hostinger / hospedagem compartilhada)

1. Envie os arquivos do projeto para o servidor (via FTP/Git/Deploy automático).
2. Aponte o domínio ou subdomínio para a pasta `public/` do projeto (DocumentRoot).
3. Certifique-se de que o PHP na hospedagem está na versão compatível (PHP 8+).
4. Configure o banco de dados de produção (importando `database.sql` e ajustando credenciais).
5. Ajuste qualquer configuração específica de ambiente (por exemplo, variáveis de ambiente `.env`).

## Git / GitHub

Este projeto já está preparado com um `.gitignore` específico para PHP (vendor, logs, arquivos temporários, IDE, etc.).

Passos básicos para publicar no GitHub (após ter o repositório criado no GitHub):

```bash
git remote add origin https://github.com/SEU-USUARIO/validacaoCarteirinha.git
git branch -M main
git push -u origin main
```

Substitua `SEU-USUARIO` pelo seu usuário do GitHub.

## Licença

Pode ser adaptado para uso interno da prefeitura ou outros órgãos. Adicione uma licença explícita (por exemplo, MIT) se desejar distribuir publicamente.
