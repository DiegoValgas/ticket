## Objetivo
Implementar integração com o gateway de pagamentos do Marcado Pago.

## Contexto
- Leia `AGENTS.md`, `README.md` e os documentos em `docs/` antes de implementar.
- Consulte `docs/architecture.md` para entender o fluxo entre rotas, controllers, Form Requests, modelos, views e Vue.
- Consulte `docs/engineering-standards.md` para seguir os padrões de backend, frontend, segurança e testes.
- Consulte `docs/agent-harness.md` para planejar a mudança, definir verificações e revisar o diff.
- Consulte `docs/runbook.md` para comandos e limitações do ambiente.
- Consulte `docs/modules/gateway_mp.md` para funcionalidades do módulo.
- Use `docs/decisions/` caso a implementação exija uma decisão de arquitetura duradoura.
- Use `mcp.json` para criação da integração.

## Definições
- Crie um arquivo de configuração `gateway.php` contendo as configurações separadas por gateway.
- Nas configurações de gateway do Marcado Pago adicione as chaves `MP_PUBLIC_KEY` e `MP_ACCESS_TOKEN` encontradas no `.env` da aplicação.
- Crie um enum definindo todos os status dos pagamentos conforme as definições do Mercado Pago.
- A integração deve ser feita diretamente nos endpois das APIs do Marcedo Pago utilizando a classe `App\Libs\Api.php` para fazer as chamadas.
- Use o namespace `App\Gateways\MercadoPago` para os arquivos de SDK da aplicação relacionados ao gateway.

## Critérios de aceitação
- [ ] Testes unitários de pedidos com cartão de crédito devem validar casos de pagamento aprovado e recusado.
- [ ] Testes unitários de pedidos com PIX e boleto devem validar apenas se a transação foi criada e está aguardando pagamento.
- [ ] Testes unitários de reembolso devem validar reembolso parcial e total.

## Restrições
- Crie apenas as classes de SDK no namespace indicado, não crie controladoras, templates ou rotas de API.

## Verificação esperada
- Execute os testes Feature relacionados ao módulo e os testes existentes afetados.
- Execute `./scripts/run php artisan test` se o ambiente permitir.
- Se algum comando não puder ser executado, registre o motivo e não declare a verificação como aprovada.

## Entrega
Resuma as mudanças, os principais arquivos alterados, as verificações executadas e suas limitações.
