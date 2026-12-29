# Mapa do sistema

## Visão geral

O repositório contém um esqueleto de aplicação web. O ambiente local é composto por Nginx e PHP-FPM no serviço `app`, MySQL no serviço `mysql` e phpMyAdmin opcional. O serviço `app` monta `./app` em `/var/www/html`. O Vite atende desenvolvimento na porta `5173`; HTTPS local usa certificados em `server/ssl`.

```text
Navegador
  ├── páginas Blade e assets Vite (Vue 3)
  └── chamadas HTTP/Axios → rotas Laravel → Form Requests → controllers
                                              ├── Eloquent → MySQL
                                              └── sessão, mail, storage
```

## Pastas principais

| Caminho | Responsabilidade |
| --- | --- |
| `app/routes/web.php` | Entrada pública, autenticação e endpoint CSRF |
| `app/routes/app.php` | Páginas e operações da área autenticada |
| `app/app/Http/Controllers/Auth` | Login, cadastro, logout e recuperação de senha |
| `app/app/Http/Controllers/App` | Operações de usuários e avatar |
| `app/app/Http/Requests` | Validação e autorização por tipo de operação |
| `app/app/Models` | Entidades Eloquent e relações |
| `app/app/Traits/Response.php` | Respostas JSON compartilhadas |
| `app/app/Libs/Api.php` | Cliente HTTP/API usado pelo frontend |
| `app/resources/views` | Shell Blade e pontos de montagem das aplicações Vue |
| `app/resources/js` | Entradas Vite, aplicações Vue, componentes e utilitários |
| `app/resources/css` | Estilos da aplicação |
| `app/database/migrations` | Evolução do esquema; cada mudança de banco deve ser versionada |
| `app/tests/Feature` | Testes de fluxo HTTP, autenticação e funcionalidades |
| `server`, `scripts`, `Dockerfile`, `docker-compose.yml` | Servidor e ambiente de desenvolvimento |

## Fluxos existentes

### Web e autenticação

`web.php` entrega as telas de autenticação e declara endpoints sob `/auth/api`. Operações de usuário autenticado estão em `routes/app.php`, agrupadas por domínio e protegidas pela configuração de middleware do Laravel. A aplicação usa sessão web; chamadas de escrita do navegador precisam manter CSRF. Verifique as rotas efetivas com `php artisan route:list` antes de alterar middlewares ou nomes.

### Frontend

As views Blade fornecem o shell e carregam as entradas JavaScript (`resources/js/auth.js`, `dashboard.js`, `users.js`). Aplicações/componentes Vue vivem em `resources/js/app` e `resources/js/components`; utilitários de comunicação e tratamento ficam em `resources/js/core`. Leia a entrada e o componente antes de mudar um fluxo para entender como o endpoint e o payload são montados.

### Persistência

Modelos em `app/Models` representam usuários, imagens e logs de acesso. Migrações em `database/migrations` são a fonte versionada do esquema. Testes PHPUnit apontam para SQLite em memória; diferenças em tipos, constraints ou comportamento do MySQL podem exigir validação adicional.

## Contratos a preservar

- URLs, métodos HTTP, nomes de rota e formatos de resposta usados pelo frontend.
- Autenticação por sessão, proteção CSRF, validação server-side e políticas de autorização.
- Integridade das relações, migrações existentes e dados persistidos.
- Comportamento de upload (tipo/tamanho), armazenamento e acesso a imagens.

Se for necessário alterar um contrato, atualize produtor e consumidor juntos e documente o impacto.
