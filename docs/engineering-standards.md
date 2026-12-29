# Padrões de engenharia

Estas convenções refletem a estrutura atual. Ao estendê-la, prefira consistência local e registre exceções com motivação.

## Backend Laravel

- Mantenha rotas declarativas em `routes/web.php` ou `routes/app.php`; controllers tratam a orquestração HTTP.
- Coloque validação específica em Form Requests de `app/Http/Requests`, evitando validação duplicada no controller.
- Use Eloquent e modelos existentes para persistência; alterações de esquema devem vir com migration versionada.
- Documente modelos e propriedades com PHPDoc seguindo `Models/User.php`: descreva `$fillable`,
  casts e cada relação. A descrição deve explicar os dados ou registros associados, sem substituir
  os tipos de retorno declarados pelo método.
- Se um registro relacionado usar soft delete e seu histórico precisar continuar visível, configure
  `withTrashed()` na relação de leitura e cubra esse comportamento em teste; mantenha registros
  removidos fora das opções para novas associações.
- Reaproveite o padrão de resposta existente (`Traits/Response.php` e controllers vizinhos) para preservar formato JSON consumido pelo frontend.
- Aplique autenticação e autorização no servidor. Ocultar controles na interface não protege um endpoint.
- Não retorne exceptions, stack traces, caminhos internos ou segredos ao cliente. Use códigos HTTP e mensagens compatíveis com os consumidores.
- Em uploads, valide MIME/tamanho, defina armazenamento explicitamente e evite confiar em nome/extensão fornecidos pelo usuário.
- Documente actions públicas de controllers com PHPDoc em português ou inglês consistente com o
  controller vizinho, incluindo a descrição dos parâmetros. Prefira um controller por recurso.
- Nas rotas autenticadas em `routes/app.php`, agrupe operações por recurso, usando prefixo e nome
  do recurso (`users.`, por exemplo) e nomes locais como `index`, `edit`, `store`, `update` e
  `destroy`. Não adicione prefixo `api` a endpoints JSON da área autenticada. Quando a URL também
  entrega a página Vue, use `expectsJson()` para escolher entre JSON e view, conforme os usuários.
- Comente cada grupo de rotas para explicitar o recurso e mantenha o comentário junto ao grupo.

## Frontend Vue

- Preserve a separação entre entradas em `resources/js/*.js`, aplicações em `resources/js/app`, componentes compartilhados e utilitários em `resources/js/core`.
- Reutilize `core/api.js` e o tratamento de erros já existente antes de criar um cliente HTTP paralelo.
- Trate carregamento, sucesso, validação e erro de rede; não presuma que toda resposta é bem-sucedida.
- Não coloque regras de autorização apenas no cliente nem exponha segredos em bundles.
- Mantenha acessibilidade básica: rótulos de formulário, foco/teclado em diálogos e texto útil para erros.
- Utilize sempre componentes Bootstrap na versão configurada na aplicação.
- Para CRUD com listagem e formulário, organize os componentes em uma pasta por recurso e separe
  `List.vue` e `Form.vue`. Declare rotas próprias para listagem, criação e edição. Reutilize
  `Filters`, `Table`, `Pagination` e `FormField` quando adequados; erros de validação devem aparecer
  junto ao input correspondente, além de uma área para erros gerais.

## Testes

- Use testes Feature para contratos HTTP e integração de autenticação/persistência, seguindo `tests/Feature`.
- Cubra caminho esperado, validação/erro e limites de autorização relevantes para a mudança.
- Evite dependência de MySQL externo nos testes existentes; PHPUnit usa SQLite em memória. Se isso não representar comportamento do MySQL, registre e valide separadamente.
- Não enfraqueça asserts ou remova cobertura para fazer uma implementação passar.

## Banco e compatibilidade

- Não edite migrations já aplicadas para alterar um esquema existente; crie nova migration.
- Considere chaves estrangeiras, índices, exclusão e consistência de dados.
- Documente `up` e `down` das migrations com PHPDoc no padrão existente. Declare índices simples
  junto à coluna com `->index()`; reserve índices compostos para constraints ou consultas que
  dependam da combinação. No `down`, remova explicitamente as foreign keys com
  `dropConstrainedForeignId` de todas as tabelas primeiro; só depois remova as tabelas.
- O ambiente Compose define MySQL 8, mas `phpunit.xml` usa SQLite. Evite SQL específico de driver sem necessidade e observe diferenças entre os dois.
- Não execute migrações destrutivas ou comandos que apaguem dados como parte de uma verificação sem autorização explícita.

## Segurança e configuração

- `.env` é local e sensível. Documente nomes de variáveis e valores fictícios, nunca valores reais.
- Credenciais do Compose são exclusivamente para desenvolvimento local; não são padrão aceitável de produção.
- Mantenha CSRF, escaping Blade, validação e autorização ativos.
- Evite registrar senha, token de reset, cookie, conteúdo integral de upload ou dados pessoais.
- Certificados autoassinados locais pertencem a `server/ssl` e não devem ser commitados.

## Regras gerais
- Não adicione dependências sem necessidade.
- Não use dados reais ou segredos em código, logs, testes ou documentação.
- Mantenha linhas de PHP, JavaScript e templates em até 100 colunas sempre que possível. Separe
  declarações e chamadas, blocos de controle e retornos com linhas em branco para facilitar revisão.
