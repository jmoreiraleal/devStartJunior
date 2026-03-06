# Como testar em localhost (Laravel + Vue)

Este repositório está como **scaffold de domínio**. Para rodar em localhost, você precisa de um projeto Laravel e Vue inicializados com dependências.

## 1) Pré-requisitos

- PHP 8.2+
- Composer
- Node.js 20+
- NPM 10+
- Banco (MySQL/PostgreSQL) opcional para testes completos

## 2) Backend (Laravel) em localhost:8000

Dentro da pasta `backend`, garanta que você tem um projeto Laravel real (com `artisan`).

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve --host=0.0.0.0 --port=8000
```

Teste de saúde:

```bash
curl -I http://localhost:8000
```

## 3) Frontend (Vue) em localhost:5173

Dentro da pasta `frontend`, garanta que há um projeto Vue real (com `package.json` e Vite):

```bash
cd frontend
npm install
npm run dev -- --host 0.0.0.0 --port 5173
```

Teste de saúde:

```bash
curl -I http://localhost:5173
```

## 4) Conexão Front -> API

No frontend, configure:

```bash
VITE_API_URL=http://localhost:8000/api
```

## 5) Teste rápido de fluxo

1. Acesse `http://localhost:5173`
2. Vá para catálogo de cursos.
3. Entre em um curso.
4. Abra uma aula e clique em **Marcar como concluída**.

## 6) Problemas comuns

- **ERR_EMPTY_RESPONSE**: serviço não está rodando na porta esperada.
- **CORS/401**: autenticação Sanctum e domínio/origem não configurados.
- **404 em /api**: backend não subiu, rota não registrada ou cache antigo.

## 7) Dica prática

Use o script de checagem de portas deste repositório:

```bash
bash scripts/test-localhost.sh
```
