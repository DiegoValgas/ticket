# Runbook local

## Serviços

`docker-compose.yml` define `app` (Nginx/PHP-FPM), `mysql` (MySQL 8) e `phpmyadmin` opcional. Portas publicadas: HTTP 80, HTTPS 443, Vite 5173, MySQL 3306 e phpMyAdmin 8081. O Nginx configurado no repositório escuta HTTPS na porta 443.

## Preparar e iniciar

Na raiz do repositório:

```bash
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout server/ssl/server.key -out server/ssl/server.crt \
  -subj "/CN=localhost"
docker compose up -d --build
```

O `.env` da aplicação deve existir em `app/.env`; compare com `app/.env.example` sem substituir configurações locais. No container, quando necessário:

```bash
./scripts/run composer install
./scripts/run npm install
./scripts/run php artisan key:generate
./scripts/run php artisan migrate
```

Não sobrescreva um `.env` ou banco de dados existentes para preparar o ambiente.

## Comandos úteis

```bash
docker compose ps
docker compose logs --tail=100 app
docker compose logs --tail=100 mysql
./scripts/run php artisan route:list
./scripts/run php artisan test
./scripts/run npm run build
./scripts/shell
```

`scripts/run` executa argumentos no container `base_app` em `/var/www/html`. `scripts/shell` abre um shell interativo.

## Problemas frequentes

- **HTTPS indisponível:** confirme existência de `server/ssl/server.crt` e `server.key`, montagem no Compose e logs do serviço `app`.
- **Aplicação sem conexão ao banco:** dentro do Docker, o host normalmente é o nome do serviço (`mysql`), não `localhost`; confira `DB_*` em `app/.env` e estado do serviço.
- **Assets não aparecem:** confirme instalação npm e execute `npm run dev` para desenvolvimento ou `npm run build` para build.
- **Script não encontra container:** suba o Compose e confira se o container tem o nome `base_app`.
- **Teste falha por driver/extensão:** confira PHP e extensões disponíveis dentro do container; não troque o banco de teste sem entender o efeito na suíte.

## Dados e limpeza

O banco é persistido em `./data/mysql`. Não use `docker compose down -v`, não apague `data/mysql` e não rode `migrate:fresh` como rotina: essas ações removem dados. Prefira comandos de leitura e testes com o banco em memória. Se uma operação destrutiva for realmente necessária, faça backup e obtenha autorização explícita.
