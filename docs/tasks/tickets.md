## Objetivo
Implementar módulo para cadastro de ingressos na área autenticada do sistema.

## Contexto
- Leia `AGENTS.md`, `README.md` e os documentos em `docs/` antes de implementar.
- Consulte `docs/architecture.md` para entender o fluxo entre rotas, controllers, Form Requests, modelos, views e Vue.
- Consulte `docs/engineering-standards.md` para seguir os padrões de backend, frontend, segurança e testes.
- Consulte `docs/agent-harness.md` para planejar a mudança, definir verificações e revisar o diff.
- Consulte `docs/runbook.md` para comandos e limitações do ambiente.
- Consulte `docs/modules/ticket.md` para funcionalidades do módulo.
- Use `docs/decisions/` caso a implementação exija uma decisão de arquitetura duradoura.
- Antes de editar, inspecione os módulos de usuários e seus testes para identificar padrões existentes. Preserve alterações preexistentes no Git.

## Definições
- A coluna de valor do ingresso no banco de dados deve ser de valor inteiro convertida para float na exibição e para inteiro na gravação do dado no modelo.

## Critérios de aceitação
- [ ] Existe uma migration para criar a tabela que conterá os dados.
- [ ] O usuário autenticado consegue cadastrar um ingresso com título, descrição e valor.
- [ ] Requisições com dados inválidos recebem erros de validação compatíveis com o padrão atual da API.
- [ ] Usuários sem autenticação não acessam as operações do módulo.
- [ ] A interface segue os padrões de navegação e componentes já usados na área autenticada.
- [ ] Testes Feature cobrem operações principais e validação.
- [ ] A documentação é atualizada se novos comandos, configurações ou decisões de arquitetura forem necessários.

## Restrições
- Preserve os contratos HTTP existentes, a sessão e a proteção CSRF do Laravel.
- Siga as convenções encontradas no módulo de usuários; não crie uma estrutura paralela sem justificativa.

## Verificação esperada
- Execute os testes Feature relacionados ao módulo e os testes existentes afetados.
- Execute `./scripts/run php artisan test` se o ambiente permitir.
- Execute `./scripts/run npm run build` para verificar a interface.
- Se algum comando não puder ser executado, registre o motivo e não declare a verificação como aprovada.
- Revise o diff para confirmar autenticação por sessão, validação server-side, compatibilidade dos contratos e ausência de arquivos gerados indevidos. Ingressos não são vinculados a usuários.

## Entrega
Resuma as mudanças, os principais arquivos alterados, as verificações executadas e suas limitações.
