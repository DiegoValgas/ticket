# Ticket

Aplicação de compra de ingressos para demonstração de integração de meios de pagamento.

## Stack e estrutura

- Laravel 12 utilizando PHP `^8.5` fornecido pela distribuição Linux Ubuntu `26.04` definida na imagem do container da aplicação.
- Vue 3 e Vite para as telas interativas.
- MySQL 8 para desenvolvimento via Docker Compose; testes usam SQLite em memória.
- Nginx e PHP-FPM no container `base_app`.

O código Laravel fica em `app/`. A configuração do ambiente local fica na raiz: `docker-compose.yml`, `Dockerfile`, `server/` e `scripts/`.

## Início rápido

1. Crie o certificado HTTPS local, a partir da raiz:

   ```bash
   openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
     -keyout server/ssl/server.key -out server/ssl/server.crt \
     -subj "/CN=localhost"
   ```

2. Suba os serviços:

   ```bash
   docker compose up -d --build
   ```

3. Instale dependências e prepare a aplicação no container, se ainda não estiverem instaladas:

   ```bash
   docker exec -it base_app composer install
   docker exec -it base_app npm install
   docker exec -it base_app php artisan key:generate
   docker exec -it base_app php artisan migrate
   ```

Abra `https://localhost`. O certificado é autoassinado. O phpMyAdmin opcional fica em `http://localhost:8081`; MySQL é exposto na porta `3306`. Credenciais de desenvolvimento estão no `docker-compose.yml` e não devem ser reutilizadas em produção.

## Comandos comuns

Os comandos de desenvolvimento rodam dentro do container `base_app`, cujo diretório de trabalho é `/var/www/html` (montado a partir de `app/`).

```bash
./scripts/run php artisan route:list
./scripts/run php artisan test
./scripts/run npm run build
./scripts/shell
```

Também é possível usar `docker exec -it base_app <comando>`. `composer test` executa `php artisan test`; `npm run dev` inicia o Vite e `npm run build` gera os assets de produção.

## Documentação para desenvolvimento agentico

Leia nesta ordem antes de implementar uma mudança:

1. [Mapa do sistema](docs/architecture.md): componentes, fluxo e localização das responsabilidades.
2. [Harness de desenvolvimento](docs/agent-harness.md): ciclo de trabalho, ferramentas e verificação.
3. [Regras do projeto](docs/engineering-standards.md): convenções, segurança e compatibilidade.
4. [Runbook](docs/runbook.md): comandos, ambiente e diagnóstico.
5. [Modelo de tarefa](docs/task-template.md): como formular trabalho para um agente.

Instruções para agentes: [`AGENTS.md`](AGENTS.md). Registre decisões que alterem convenções ou arquitetura em [`docs/decisions/`](docs/decisions/).

## Configuração

Use `app/.env.example` como referência para `app/.env`. Não inclua segredos, certificados privados, dumps, uploads nem dados reais em commits. Confira `docker-compose.yml` para variáveis e portas do ambiente local.

## Testes e limitações conhecidas

Os testes ficam em `app/tests/Feature` e usam SQLite em memória conforme `app/phpunit.xml`. Testes automatizados cobrem autenticação, usuários e avatar. Mudanças em interface também devem ser verificadas com build do Vite e inspeção manual quando o ambiente permitir. Consulte [harness](docs/agent-harness.md) para selecionar o nível proporcional de verificação.
