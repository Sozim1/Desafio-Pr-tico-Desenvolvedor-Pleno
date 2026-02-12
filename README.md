# SaaS Sales (Multi-tenant) — Starter Kit

Este repositório é um **starter kit** para o desafio: API REST (Laravel) + SPA (Vue) + MySQL + Redis + Queue Worker + Docker Compose.

> Backend alvo: **Laravel 12** (PHP 8.2+).  
> Observação: este starter kit não inclui o código do Laravel instalado — ele organiza o ambiente e a arquitetura.  

## Pré-requisitos

- Docker
- Docker Compose

## Subir o ambiente (1 comando)

```bash
docker compose up -d --build
```

## Backend (Laravel)

### 1) Criar o projeto Laravel dentro do container

```bash
docker compose exec app composer create-project laravel/laravel .
```

### 2) Configurar `.env`

Copie o exemplo:

```bash
cp .env.example .env
```

Depois gere a key:

```bash
docker compose exec app php artisan key:generate
```

### 3) Instalar dependências do desafio

Sugestões:

```bash
docker compose exec app composer require laravel/sanctum spatie/laravel-permission barryvdh/laravel-dompdf
docker compose exec app php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
docker compose exec app php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

### 4) Migrations + Seed

```bash
docker compose exec app php artisan migrate --seed
```

### 5) Rodar testes

```bash
docker compose exec app php artisan test
```

## Frontend (Vue + Vue Router)

O serviço `frontend` sobe um Vite dev server em `http://localhost:5173`.

Dentro de `./frontend`, crie seu app:

```bash
cd frontend
npm create vite@latest . -- --template vue
npm install
npm install vue-router axios
```

## Acessos

- API: `http://localhost:8080`
- Mailhog (captura de e-mails): `http://localhost:8025`
- MySQL (host): `localhost:3307` (usuário `saas`, senha `saas`)
- Redis (host): `localhost:6379`
- Frontend: `http://localhost:5173`

## Docs

- `ARCHITECTURE.md`
- `docs/openapi.yaml`
