# Arquitetura Técnica — LUXOR Negócios Imobiliários

## Visão Geral

Sistema web completo em **PHP 8.2+ (MVC puro, PSR-4 próprio, zero dependências obrigatórias de runtime Node.js ou Composer)** + **MySQL 8 / MariaDB via PDO** + **Bootstrap 5.3 + Chart.js**.

## Separação de Camadas

- **Front Controller (`public/index.php`):** Carrega autoloader, `.env`, conexão PDO, sessão segura, captura automática de parâmetros UTM e despacha para o `Router`.
- **Núcleo (`app/Core/`):**
  - `Autoloader.php` — Autoload PSR-4 leve para namespace `App\`.
  - `Env.php` — Carregamento seguro de variáveis de ambiente.
  - `Database.php` — Conexão PDO singleton com `ATTR_EMULATE_PREPARES => false` e `utf8mb4`.
  - `Session.php` — Sessões `httponly`, `samesite=Lax`, `secure` em HTTPS, flash messages e preservação de `old()`.
  - `Csrf.php` — Proteção contra CSRF com `hash_equals` para formulários e chamadas AJAX (`X-CSRF-TOKEN`).
  - `Auth.php` — Autenticação `password_hash`/`password_verify`, rate-limiting em `login_attempts`, rehash automático e verificação granular de permissões (`Auth::can()`).
  - `Router.php` — Roteamento amigável + processamento de redirecionamentos 301/302 do banco (`seo_redirects`) + página 404 personalizada.
- **Serviços (`app/Services/`):**
  - `UploadService.php` — Validação de tamanho, extensão, MIME real (`finfo_file`), `getimagesize()`, nomes aleatórios e conversão automática WebP (GD).
  - `SeoService.php` — Geração de JSON-LD Schema.org (`RealEstateAgent`, `WebSite`, `BreadcrumbList`, `Apartment`/`House`/`Residence` + `RealEstateListing` + `Offer`).
  - `MailService.php` — Notificação de novos leads com registro em `storage/logs/mail.log`.
  - `ExportService.php` — Exportação nativa CSV (UTF-8 BOM) e Excel (`.xls` SpreadsheetML).
  - `BackupService.php` — Dump SQL completo via PDO (compatível com hospedagem compartilhada Plesk sem `exec()`).
  - `ActivityLogger.php` — Trilha de auditoria administrativa em `activity_logs`.
- **Models (`app/Models/`):** `PropertyModel`, `LeadModel`, `CatalogModel`, `PageModel`, `SeoModel`, `RedirectModel`, `SettingModel`, `UserModel`.
- **Controllers (`app/Controllers/` e `app/Controllers/Admin/`):** Separação estrita entre site público, captura de leads, SEO técnico e módulos administrativos.

## Segurança e LGPD

1. **SQL Injection:** 100% das consultas utilizam PDO prepared statements.
2. **XSS:** Helper global `e()` em todas as views e `sanitize_rich_html()` para conteúdos editoriais.
3. **CSRF:** Obrigatório em todos os formulários POST e requisições AJAX mutantes.
4. **Força Bruta:** Bloqueio temporário por IP e e-mail após tentativas falhas (`login_attempts`).
5. **Uploads:** Pasta `public/uploads/.htaccess` desativa execução de scripts PHP/CGI; nomes aleatórios e verificação MIME real.
6. **LGPD:** Consentimento explícito obrigatório com data/hora e IP nos formulários públicos, banner de cookies configurável, Política de Privacidade, Política de Cookies e Termos de Uso.
7. **Controle de Acesso (RBAC):** Perfis `admin`, `manager` e `broker` com 20 permissões granulares em `permissions` e `role_permissions`.
