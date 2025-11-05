# SEHAB - Formulário (Projeto Laravel)

Este repositório contém um pequeno sistema Laravel com um formulário público para cadastro de pessoas e uma área administrativa para gerenciar os registros. O visual foi adaptado para um estilo limpo (branco/verde) inspirado na identidade SEHAB/Porta de Entrada.

Este README explica como levar o projeto para sua máquina, instalar dependências, configurar o banco e e‑mail, rodar migrations/seed e iniciar o servidor.

---

## Requisitos

- PHP 8.1+ (compatível com a versão do Laravel do projeto)
- Composer
- MySQL (ou SQLite para desenvolvimento)
- Node.js/NPM (opcional se quiser compilar assets localmente)
- Acesso ao GitHub para clonar (ou usar download ZIP)

## Clonar o repositório

Por SSH:

```bash
git clone git@github.com:SEU-USER/NOME-DO-REPO.git
cd NOME-DO-REPO
```

Por HTTPS:

```bash
git clone https://github.com/SEU-USER/NOME-DO-REPO.git
cd NOME-DO-REPO
```

Se você estiver usando Codespaces e quer baixar para sua máquina local, comite e dê push no Codespace e então clone normalmente a partir do GitHub.

## Instalar dependências PHP

```bash
composer install
```

## Configurar variáveis de ambiente

Copie o exemplo e edite `.
.env` com suas credenciais:

```bash
cp .env.example .env
php artisan key:generate
```

Principais variáveis a ajustar no `.env`:

- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`
- (opcional) `ADMIN_USER` e `ADMIN_PASS` — usados pelo seeder para criar a conta admin inicial

### Exemplo (MySQL)

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sehab_db
DB_USERNAME=sehab_user
DB_PASSWORD=senha
```

### Alternativa rápida: SQLite (rápido para testar)

```bash
touch database/database.sqlite
# no .env use:
DB_CONNECTION=sqlite
# remova/ignore as variáveis DB_HOST/DB_USERNAME/DB_PASSWORD
```

## Configurar e‑mail (recomendado Mailtrap para dev)

Mailtrap é recomendado em desenvolvimento. No `.env`:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=seu_usuario_mailtrap
MAIL_PASSWORD=sua_senha_mailtrap
MAIL_FROM_ADDRESS=no-reply@sehab.rs.gov.br
MAIL_FROM_NAME="SEHAB RS"
```

## Rodar migrations e seed

Isso criará as tabelas `registrations`, `notification_emails` e também um admin inicial (valores vindos de `ADMIN_USER`/`ADMIN_PASS` ou `admin`/`changeme` por padrão) e um e‑mail de notificação padrão.

```bash
php artisan migrate --seed
```

Se ocorrer erro de conexão com banco, verifique o `.env` e se o serviço MySQL está rodando.

## Rodar o servidor local

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Abra no navegador:

- Página pública (formulário): http://localhost:8000/
- Área administrativa (login): http://localhost:8000/admin/login

## Credenciais iniciais

Usuário/senha gerados pelo seeder ou pelas variáveis de ambiente:

- Usuário: `ADMIN_USER` no `.env` (padrão `admin`)
- Senha: `ADMIN_PASS` no `.env` (padrão `changeme`)

## Frontend e identidade visual

- As views usam Bootstrap via CDN e um esquema de cores branco/verde inspirado na identidade mostrada na imagem de referência (SEHAB / Porta de Entrada).
- Para mostrar o logotipo na página pública, coloque a imagem em `public/images/logo.png`.
- Caso queira compilar assets com tooling local (Tailwind, Vite), instale dependências Node e rode `npm install` + `npm run dev`. Neste projeto o layout básico já funciona sem build.

## Enviar notificações por e‑mail

- Ao criar um registro público, o sistema envia um e‑mail para todos os endereços presentes na tabela `notification_emails`.
- Para adicionar endereços, edite diretamente o DB (ou depois eu implemento uma tela admin para gerenciar esses e‑mails).

## Como baixar do Codespace (resumo)

1. No Codespace:

```bash
cd /workspaces/codespaces-blank/forms-sehab-rs
git add .
git commit -m "Salvar trabalho do Codespace"
# se já existir remote origin
git push origin HEAD
```

2. Na sua máquina local: clone o repositório GitHub como mostrado acima.

Se não quiser usar `git`, na interface do GitHub do repositório clique em **Code > Download ZIP**.

## Troubleshooting rápido

- "Could not open input file: artisan": você não está dentro da pasta do projeto (verifique `pwd`).
- "Composer could not find a composer.json": execute os comandos dentro da pasta que contém `composer.json`.
- Erros de e‑mail: verifique `MAIL_*` no `.env`.
- Erros de migração: verifique conexão com banco e permissões.

## Próximos passos que posso ajudar a implementar

- Tela admin para gerenciar `notification_emails` (adicionar/remover)
- Autenticação admin com middleware formal (usar Laravel auth ou Breeze)
- Validação/mascara de CPF no frontend e backend
- Melhorar acessibilidade e testes automatizados

Se quiser, eu adapto o repositório para gerar as views de gestão de e‑mails ou integrar autenticação Laravel completa.
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
