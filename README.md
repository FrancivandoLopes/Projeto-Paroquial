# Portal Paroquial — Paróquia Nossa Senhora da Conceição Aparecida

Portal público + painel administrativo (CMS) para a paróquia e suas 6 comunidades.
**Laravel 12 · PHP 8.2+ · MySQL · Blade + Tailwind CSS.** Cores: azul `#062173` e dourado `#D9AF0D`.

## Como executar

Requisitos: PHP 8.2+ (extensões `pdo_mysql`, `mbstring`, `gd`, `fileinfo`), Composer e MySQL 8 / MariaDB 10.6+.

```bash
# 1. Banco de dados
mysql -u root -p -e "CREATE DATABASE portal_paroquial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Dependências + configuração
composer install
cp .env.example .env          # ajuste DB_USERNAME / DB_PASSWORD
composer setup                # gera APP_KEY, cria tabelas, dados iniciais e o link de imagens

# 3. Rodar
php artisan serve             # http://localhost:8000
```

Painel: **http://localhost:8000/admin** — login do administrador geral definido em `.env`
(`ADMIN_EMAIL` / `ADMIN_PASSWORD`; padrão `admin@paroquia.test` / `trocar-senha-123`). **Troque antes de publicar.**

Em ambiente `local` o seeder também cria conteúdo de demonstração e um administrador de comunidade de exemplo
(`fatima@paroquia.test` / `senha-demo-123`, restrito a Nossa Senhora de Fátima). Em produção use `APP_ENV=production` e
`APP_DEBUG=false`: só a estrutura real é criada.


### CSS
Sem build, o Tailwind é carregado por CDN (basta internet no navegador). Para produção (mais rápido, sem CDN):
```bash
npm install && npm run build
```

### Testes
```bash
php artisan test     # usa SQLite em memória (extensão pdo_sqlite)
```

## Níveis de acesso (RBAC)

| Nível | Quem | O que pode |
|---|---|---|
| 1 | Administrador geral | Tudo: comunidades, usuários, grupos/pastorais, conteúdos paroquiais, configurações, mensagens |
| 2 | Administrador de comunidade | Notícias, eventos, fotos e horários **só das suas comunidades**; atualiza grupos que atuam nelas; vê (somente leitura) o conteúdo paroquial |
| 3 | Visitante | Consulta pública, sem cadastro |

As regras ficam em `app/Policies/*` (por comunidade) e nos middlewares `admin` / `admin.geral`.
Validação no servidor impede um administrador de comunidade de publicar em comunidade alheia.

## Estrutura

- `routes/web.php` — site público e `/admin`
- `app/Http/Controllers/{Site,Admin}` — controllers; `Concerns/` tem a lógica de publicação/imagens
- `app/Models` — Community, Ministry (grupos **e** pastorais), Post, Event, Schedule, Gallery, User, Setting…
- `database/migrations` — esquema relacional (N:N notícia/evento/grupo ↔ comunidades, tabelas `*_community`)
- `resources/views/site` e `resources/views/admin` — telas; `components/admin` — campos de formulário
- `config/portal.php` — categorias, tipos de horário e campos de "Configurações do portal"

## Publicação
Rascunho, publicar agora ou **agendar** (aparece sozinho no horário, sem tarefa agendada). Todas as publicações guardam autor, data de criação e de publicação.

## Em produção
`php artisan config:cache route:cache view:cache` · aponte o servidor web para `public/` · mantenha `storage/` e `bootstrap/cache` graváveis.
