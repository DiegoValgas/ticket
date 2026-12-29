# Harness de desenvolvimento agentico

Harness é o conjunto de contexto, restrições, ferramentas e verificações que torna o trabalho de um agente observável e repetível. Neste repositório, `AGENTS.md` define o comportamento geral, os documentos descrevem arquitetura e procedimentos, e os testes/builds fornecem evidência de qualidade.

## Ciclo de execução

1. **Entender** — leia `AGENTS.md`, este documento e a documentação da camada afetada; inspecione implementação, testes, configuração e estado do Git.
2. **Definir** — transforme o pedido em resultado observável e critérios de aceitação. Liste contratos afetados e riscos. Para tarefa ampla, divida em etapas pequenas.
3. **Explorar** — siga o fluxo real desde rota/tela até persistência e retorno. Verifique comandos e dependências disponíveis; não invente API ou configuração.
4. **Implementar** — faça uma mudança focada, mantendo padrões do projeto. Prefira uma alteração vertical coerente (rota/validação/lógica/interface/teste) a abstrações prematuras.
5. **Verificar** — execute as verificações mais próximas da mudança e, quando razoável, a suíte relevante. Registre comandos e resultados reais.
6. **Revisar** — examine diff, efeitos colaterais, segurança, migrações, documentação e estado do Git. Corrija problemas introduzidos.
7. **Entregar** — resuma comportamento alterado, evidências de verificação e limitações que ainda importam.

## Critérios de aceitação

Antes de editar, expresse os critérios como resultados verificáveis. Exemplos:

- Endpoint aceita payload válido e rejeita payload inválido sem gravar dados indevidos.
- Usuário sem sessão não acessa recurso privado; sessão válida mantém comportamento esperado.
- Componente exibe estados de carregamento, sucesso e erro de acordo com a resposta real.
- Migração pode ser aplicada em banco limpo e rollback é compreensível quando reversível.
- Build/teste relevante passa, ou a falha existente/limitação do ambiente é registrada com clareza.

Não transforme suposições de implementação em requisito sem conferir código e pedido.

## Checklist de convenções antes de concluir

Use os módulos vizinhos como padrão concreto e confira cada item aplicável no diff:

- **Migrations:** documente `up` e `down` com os blocos PHPDoc usados nas migrations existentes.
  Crie índices simples na definição da coluna (`->index()`); use índices compostos apenas quando
  a consulta ou uma constraint exigir a combinação. Para rollback, remova explicitamente as
  chaves estrangeiras com `dropConstrainedForeignId` de todas as tabelas primeiro; em uma etapa
  posterior, remova as tabelas.
- **Rotas:** documente cada grupo de rotas no padrão local. Não crie prefixo `api` em rotas da
  aplicação autenticada. Agrupe operações CRUD por recurso (`prefix` e `name`) e use `index`,
  `edit`, `store`, `update` e `destroy` dentro do grupo. Quando a mesma URL atende a página e ao
  cliente Vue, a action deve distinguir HTML de JSON por `expectsJson()`, como `UsersController`.
- **Controllers e requests:** mantenha um controller por recurso. Documente cada método público
  com propósito e parâmetros; importe constantes usadas em vez de nomes fully qualified no corpo.
  Cada Form Request deve documentar seus métodos `authorize`, `rules` e `messages`, e fornecer
  mensagens explícitas para todas as regras que possam falhar.
- **Modelos:** documente classes e propriedades do modelo com PHPDoc no padrão de `User`, incluindo
  `$fillable`, casts e relações. Descreva o objetivo de cada relação e os atributos que podem ser
  preenchidos em massa; mantenha o tipo de retorno compatível com a relação Eloquent declarada.
  Quando relações históricas precisarem continuar acessíveis após soft delete, use `withTrashed()`
  na relação apropriada e teste a leitura do registro relacionado removido.
- **Vue:** separe cada recurso em pasta própria com `List.vue` e `Form.vue`, e declare rotas
  distintas para lista, cadastro e edição. Reutilize `Filters`, `Table`, `Pagination` e `FormField`
  quando apropriado. Exiba erros de validação junto aos campos e erros gerais no formulário.
- **Formatação Vue/JavaScript:** mantenha cada linha de templates e JavaScript com no máximo
  100 colunas. Quebre tags, atributos, objetos e chamadas longas em múltiplas linhas. No bloco
  `<script setup>`, agrupe imports e declarações relacionadas, separando os grupos por uma linha
  em branco; separe também funções entre si e a lógica dos retornos antecipados, seguindo
  `resources/js/app/users/Form.vue`.
- **Formato:** em PHP, JavaScript e templates, limite linhas a aproximadamente 100 colunas.
  Separe visualmente declaração de variáveis e chamadas subsequentes, blocos de controle e o
  retorno final da função com linhas em branco, seguindo os arquivos vizinhos.

## Seleção de verificações

Execute dentro do container (`./scripts/run ...`) salvo quando a ferramenta estiver disponível no host. Adapte a verificação ao escopo:

| Mudança | Evidência recomendada |
| --- | --- |
| Controller, request, rota ou modelo | teste Feature do domínio; `php artisan route:list` se rotas/middleware mudaram |
| Vue, JavaScript ou CSS | `npm run build`; teste/inspeção do fluxo quando disponível |
| Migração | revisão da migração e teste de aplicação em banco de teste; considere diferenças MySQL/SQLite |
| Configuração, Docker ou servidor | revisão dos arquivos e inicialização/inspeção do serviço afetado se disponível |
| Documentação | conferir links, caminhos, nomes de comandos e consistência com arquivos reais |
| Mudança transversal | verificações dos domínios afetados e `php artisan test` quando viável |

Comandos comuns:

```bash
./scripts/run php artisan test
./scripts/run php artisan test --filter=UsersControllerTest
./scripts/run php artisan route:list
./scripts/run npm run build
```

Os nomes de testes devem ser conferidos em `app/tests`; os exemplos acima refletem a estrutura atual. Se container/dependências não estiverem prontos, explique o bloqueio e não declare sucesso.

## Diagnóstico como parte do harness

Se uma verificação falhar, determine se a causa está na mudança ou no ambiente. Consulte logs de teste, `storage/logs/laravel.log` dentro do container, logs de Docker e configuração aplicável. Corrija falhas causadas pela mudança. Não masque falhas com alterações amplas de configuração nem atualize dependências como atalho.

## Revisão final

Confirme:

- diff limitado ao objetivo e sem arquivos/segredos gerados indevidamente;
- validação, autorização e tratamento de erros no servidor;
- frontend alinhado ao contrato HTTP e sem dados sensíveis em console/log;
- migrações consistentes e documentação atualizada;
- testes executados listados com resultado verdadeiro;
- riscos ou validações não executadas descritos sem exagerar a confiança.
- convenções concretas de migrations, rotas, controllers, requests, modelos e divisão de
  componentes Vue conferidas contra o checklist acima.

## Evolução do harness

Quando uma tarefa revela uma lacuna recorrente (comando ausente, contrato ambíguo, falha difícil de diagnosticar), atualize a instrução mais próxima da causa. Mantenha regras gerais em `AGENTS.md`, procedimentos em `docs/`, decisões duradouras em `docs/decisions/` e comportamento executável em código/testes. Evite duplicar a mesma regra em vários documentos.
