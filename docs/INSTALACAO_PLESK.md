# Guia de Instalação e Implantação no Plesk — LUXOR Negócios Imobiliários

Este documento apresenta o passo a passo completo para implantar o sistema **LUXOR — Negócios Imobiliários** em hospedagem compartilhada ou VPS gerenciada com **Plesk**, sem necessidade de Node.js, Docker ou processos permanentes.

---

## 1. Requisitos do Servidor (Plesk)

- **PHP:** 8.2 ou superior (recomendado PHP 8.2 ou 8.3 via FPM / Apache)
- **Extensões PHP necessárias:** `pdo`, `pdo_mysql`, `mbstring`, `fileinfo`, `gd` (para conversão automática WebP), `json`, `openssl`, `session`
- **Banco de Dados:** MySQL 8.0+ ou MariaDB 10.4+
- **Servidor Web:** Apache com `mod_rewrite` ativo (ou Nginx com diretiva `try_files` configurada abaixo)
- **SSL/HTTPS:** Certificado Let's Encrypt ativo pelo Plesk

---

## 2. Estrutura de Pastas

```text
/httpdocs/
├── app/                # Núcleo MVC, Controllers, Models, Services e Views (privado)
├── config/             # Configurações e rotas (privado)
├── database/           # schema.sql e seed.sql (privado)
├── docs/               # Documentação técnica e guia Plesk
├── public/             # >>> RAIZ DO DOCUMENTO (Document Root) <<<
│   ├── index.php       # Front Controller
│   ├── .htaccess       # URLs amigáveis, cache, GZIP e cabeçalhos de segurança
│   ├── assets/         # CSS, JS, logo4.png, favicon, imagens institucionais
│   └── uploads/        # Fotos de imóveis e proprietários (execução PHP bloqueada)
├── scripts/            # Scripts CLI para cron (backup_db.php, cron_tasks.php, set_password.php)
├── storage/            # Logs, backups SQL, cache e sessões (privado)
└── .env                # Credenciais do ambiente (NUNCA versionar)
```

---

## 3. Passo a Passo de Instalação no Plesk

### Passo 1 — Enviar os arquivos
Envie todo o projeto para o diretório do domínio no Plesk (normalmente `/httpdocs`), via Git do Plesk, SFTP ou Gerenciador de Arquivos.

### Passo 2 — Configurar o Document Root (Diretório Público Separado)
No painel Plesk:
1. Acesse **Domínios > [seu-dominio.com.br] > Configurações de hospedagem**.
2. Em **Raiz do documento (Document root)**, altere de `httpdocs` para:
   ```text
   httpdocs/public
   ```
3. Salve as alterações. Isso mantém `.env`, `app/`, `config/`, `database/` e `storage/` completamente fora da área acessível pela web.

> **Caso o seu plano compartilhado não permita alterar o Document Root:**
> Renomeie `.htaccess.plesk-root.example` para `.htaccess` na raiz `httpdocs/`. Ele bloqueia acesso direto às pastas internas e encaminha as requisições para `public/`.

### Passo 3 — Selecionar PHP 8.2+
1. Acesse **Domínios > [seu-dominio.com.br] > Configurações de PHP**.
2. Selecione **PHP 8.2** ou **8.3** (FPM servido pelo Apache).
3. Verifique se `file_uploads = On`, `upload_max_filesize = 16M` e `post_max_size = 32M`.

### Passo 4 — Criar o Banco de Dados MySQL e Importar o SQL
1. No Plesk, acesse **Bancos de Dados > Adicionar Banco de Dados**.
2. Crie o banco (ex.: `luxor_imobiliaria`) e um usuário dedicado com senha forte.
3. Abra o **phpMyAdmin** do banco recém-criado e importe na ordem:
   1. `database/schema.sql` (cria todas as 26 tabelas, chaves estrangeiras e índices)
   2. `database/seed.sql` (cria perfis, permissões, usuários iniciais, cidades/bairros, etapas do CRM, páginas institucionais/SEO e portfólio inicial)

### Passo 5 — Configurar Variáveis de Ambiente (`.env`)
1. Copie `.env.example` para `.env` na raiz (`httpdocs/.env`):
   ```bash
   cp .env.example .env
   ```
2. Edite `.env` com os dados reais do Plesk:
   ```ini
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://www.imoveisluxor.com.br
   APP_KEY=GERE_UMA_CHAVE_ALEATORIA_LONGA_AQUI
   FORCE_HTTPS=true

   DB_DRIVER=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=luxor_imobiliaria
   DB_USERNAME=SEU_USUARIO_MYSQL
   DB_PASSWORD=SUA_SENHA_MYSQL_FORTE
   ```

### Passo 6 — Permissões de Pastas
Garanta permissões seguras de escrita apenas onde o PHP precisa gravar:
```bash
chmod 755 public/uploads public/uploads/imoveis public/uploads/leads public/uploads/brokers
chmod 750 storage storage/logs storage/backups storage/cache storage/sessions
chmod 600 .env
```

### Passo 7 — Apontamento de Domínio e HTTPS (SSL)
1. Aponte os registros DNS `A` (`@` e `www`) para o IP do servidor Plesk.
2. No Plesk, acesse **Certificados SSL/TLS > Instalar Certificado Let's Encrypt** (incluindo `www`).
3. Ative a opção **Redirecionamento permanente 301 de HTTP para HTTPS** nas Configurações de Hospedagem do Plesk (e mantenha `FORCE_HTTPS=true` no `.env`).

### Passo 8 — Se utilizar Nginx como proxy puro (sem Apache)
Em **Configurações de Apache e Nginx > Diretivas adicionais do Nginx**, adicione:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
location ~ /\.(env|git|htaccess) {
    deny all;
}
location ~* ^/uploads/.*\.php$ {
    deny all;
}
```

---

## 4. Primeiro Acesso ao Painel Administrativo

Acesse `https://seudominio.com.br/admin/login`.

Usuários iniciais criados pelo `seed.sql` (senha temporária inicial: `password`):
- **Administrador:** `admin@imoveisluxor.com.br`
- **Gerente:** `gerencia@imoveisluxor.com.br`
- **Corretor (Demo):** `corretor@imoveisluxor.com.br`

> **AÇÃO OBRIGATÓRIA NO PRIMEIRO LOGIN:**
> Altere imediatamente a senha de todos os usuários pelo botão de chave no topo do painel (`/admin/minha-senha`) ou via SSH/CLI no Plesk:
> ```bash
> /opt/plesk/php/8.2/bin/php /var/www/vhosts/SEU_DOMINIO/httpdocs/scripts/set_password.php admin@imoveisluxor.com.br 'SuaNovaSenhaForte@2026'
> ```
> Também remova ou substitua os registros marcados como **`DEMO`** / **`[DEMONSTRAÇÃO]`** em Imóveis e no CRM antes da divulgação comercial.

---

## 5. Tarefas Agendadas (Cron Jobs no Plesk)

Em **Ferramentas e Configurações > Tarefas Agendadas (Cron)** ou no menu do domínio:

1. **Backup automático diário do banco MySQL (03:00):**
   ```text
   /opt/plesk/php/8.2/bin/php /var/www/vhosts/SEU_DOMINIO/httpdocs/scripts/backup_db.php
   ```
   *(Mantém automaticamente os últimos 14 arquivos `.sql` em `storage/backups/`).*

2. **Manutenção e monitoramento diário (04:00):**
   ```text
   /opt/plesk/php/8.2/bin/php /var/www/vhosts/SEU_DOMINIO/httpdocs/scripts/cron_tasks.php
   ```

---

## 6. Checklist Pós-Implantação

- [ ] Site público abre em HTTPS sem erros de certificado (`https://...`)
- [ ] `https://seudominio.com.br/sitemap.xml`, `/robots.txt` e `/llms.txt` respondem com HTTP 200
- [ ] Acesso a `/.env` retorna 403/404 (bloqueado)
- [ ] Senhas padrão alteradas em `/admin/minha-senha`
- [ ] Número de WhatsApp, e-mail, Google Analytics 4, Search Console e Meta Pixel revisados em `/admin/configuracoes`
- [ ] Envio de teste em `/contato`, `/vender-meu-imovel` (com foto) e botão WhatsApp confirmados aparecendo no CRM Kanban (`/admin/crm`)
- [ ] Primeiro backup gerado com sucesso em `/admin/configuracoes#backups`
