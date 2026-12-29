# Instruções para agentes

Estas instruções se aplicam a todo o repositório. Leia `README.md` e os documentos em `docs/` antes de mudanças que cruzem mais de uma camada.

## Antes de editar

1. Inspecione a implementação relacionada e os testes existentes. Não deduza comportamento apenas pelo nome de uma rota ou componente.
2. Confira `git status` e preserve alterações preexistentes do usuário.
3. Identifique o comportamento esperado, casos de falha e arquivos provavelmente afetados. Para trabalho maior, registre um plano curto antes de implementar.
4. Faça perguntas apenas se uma decisão necessária não puder ser inferida do código, dos requisitos ou destas instruções.

## Durante a mudança

- Faça a alteração menor e coerente que resolva o objetivo; mantenha padrões já usados pelo projeto.
- Siga `docs/engineering-standards.md` para fronteiras entre rotas, controllers, requests, modelos e Vue.
- Preserve os contratos HTTP já usados pelos clientes JavaScript e o middleware de sessão/CSRF do Laravel.
- Não adicione dependências, comandos destrutivos, migrações de dados irreversíveis ou mudanças de infraestrutura sem necessidade explícita.
- Nunca exponha segredos, tokens, dados pessoais ou conteúdo de `.env` em documentação, logs ou respostas.
- Atualize documentação e testes quando comportamento, contrato, configuração ou procedimento mudar.

## Verificação e entrega

- Escolha verificações proporcionais usando `docs/agent-harness.md`. Não alegue que algo foi testado se o comando não foi executado.
- Ao final, informe o que mudou, os arquivos principais, verificações executadas e qualquer limitação observada.
- Não reverta alterações alheias ao escopo.

## Mapa rápido

- Aplicação Laravel: `app/app`, `app/routes`, `app/resources`, `app/database`.
- Testes: `app/tests`; configuração PHPUnit: `app/phpunit.xml`.
- Ambiente: `docker-compose.yml`, `Dockerfile`, `server/`, `scripts/`.
- Visão geral e comandos: `README.md`; demais orientações: `docs/`.
