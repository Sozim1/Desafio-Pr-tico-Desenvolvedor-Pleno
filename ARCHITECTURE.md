# ARCHITECTURE

## Objetivo

Construir um SaaS multi-tenant (múltiplas lojas) em **single database tenancy**, com isolamento por `store_id`, autenticação com Sanctum e controle de acesso por roles/perms.

## Multi-tenancy (single DB)

- Tabela `stores` representa o tenant.
- Todo dado "da loja" carrega `store_id` e é filtrado por ele.
- O tenant corrente é determinado pelo usuário autenticado (`users.store_id`).

### Garantia de isolamento

1. **DB constraints + índices**
   - Índices em `store_id` em todas as tabelas tenant-owned.
   - Uniques compostos (ex: `products(store_id, sku)`).

2. **Camada de aplicação**
   - `BelongsToStore` trait aplica `GlobalScope` (`where store_id = currentStoreId()`).
   - `SetCurrentStore` middleware define `currentStoreId()` e também configura `Spatie\Permission` com Teams usando `store_id`.

## Autenticação (Sanctum)

- Login gera token e retorna para o frontend (Bearer token).
- Rotas API protegidas por `auth:sanctum`.
- Tokens podem ter abilities (ex: `sales:write`, `reports:read`).

## Autorização (Roles/Permissions)

- `Admin da Loja`: gerencia tudo.
- `Vendedor`: gerencia **clientes e vendas** (não altera produtos/estoque direto).

Implementação recomendada: `spatie/laravel-permission` com **Teams**:
- `teams = true`
- `team_foreign_key = store_id`

Assim, roles/perms ficam isolados por loja.

## Estoque + Vendas (transacional)

Ao registrar venda:
- `DB::transaction()`
- Lock pessimista no produto: `Product::where(...)->lockForUpdate()->first()`
- Validar `stock >= qty`
- Debitar e persistir itens + venda
- Commit

## Cache (Redis)

- Dashboard / relatórios pesados: `Cache::tags(['store:'.$storeId])->remember(...)`
- Invalidar tag em eventos de venda criada/alterada.

## Queue (Redis) + Export PDF

- Endpoint dispara `ExportSalesReportJob` (responde 202).
- Job:
  - Gera PDF (DomPDF) com resumo
  - Salva em `storage/app/reports/...`
  - Envia e-mail ao solicitante com link/attachment.

## Pastas sugeridas

- `app/Http/Middleware/SetCurrentStore.php`
- `app/Models/Concerns/BelongsToStore.php`
- `app/Actions/Sales/CreateSaleAction.php`
- `app/Jobs/ExportSalesReportJob.php`
- `app/Http/Controllers/Api/V1/...`

## Testes mínimos

- Isolamento: usuário A não lê/edita dados de store B.
- Permissões: vendedor não cria produto.
- Transação: estoque não fica negativo em concorrência.
- Job: endpoint despacha job e e-mail é enfileirado.
