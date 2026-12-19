#!/usr/bin/env python3
"""
LUXOR NEGÓCIOS IMOBILIÁRIOS — Suite de Validação Estática, Segurança, Rotas e Integridade SQL.
"""
import os
import re
import sqlite3
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
ERRORS = []
WARNINGS = []
PASSED = []


def ok(msg: str) -> None:
    PASSED.append(msg)
    print(f"  [OK] {msg}")


def err(msg: str) -> None:
    ERRORS.append(msg)
    print(f"  [ERRO] {msg}")


def warn(msg: str) -> None:
    WARNINGS.append(msg)
    print(f"  [AVISO] {msg}")


def strip_php_strings_and_comments(code: str) -> str:
    """Remove comentários e literais de string para validar balanceamento de delimitadores."""
    out = []
    i = 0
    n = len(code)
    in_php = False
    while i < n:
        if not in_php:
            idx = code.find("<?php", i)
            idx_echo = code.find("<?=", i)
            cands = [x for x in (idx, idx_echo) if x != -1]
            if not cands:
                break
            nxt = min(cands)
            in_php = True
            i = nxt + (5 if nxt == idx else 3)
            continue

        ch = code[i]
        nxt2 = code[i:i+2]

        if nxt2 == "?>":
            in_php = False
            i += 2
            continue
        if nxt2 == "//":
            nl = code.find("\n", i)
            i = n if nl == -1 else nl + 1
            continue
        if nxt2 == "/*":
            end = code.find("*/", i + 2)
            i = n if end == -1 else end + 2
            continue
        if ch in ("'", '"'):
            quote = ch
            i += 1
            while i < n:
                if code[i] == "\\":
                    i += 2
                    continue
                if code[i] == quote:
                    i += 1
                    break
                i += 1
            continue
        out.append(ch)
        i += 1
    return "".join(out)


def check_php_files():
    print("\n1. Verificando arquivos PHP (PSR-4, delimitadores, segurança)...")
    php_files = list((ROOT / "app").rglob("*.php")) + list((ROOT / "config").rglob("*.php")) + [
        ROOT / "public" / "index.php",
        ROOT / "scripts" / "backup_db.php",
        ROOT / "scripts" / "set_password.php",
        ROOT / "scripts" / "cron_tasks.php",
    ]

    dangerous_pattern = re.compile(r"\b(eval|shell_exec|passthru|system|proc_open)\s*\(")

    for pf in sorted(php_files):
        text = pf.read_text(encoding="utf-8")
        rel = pf.relative_to(ROOT)

        # Checa balanceamento de {}, (), [] dentro dos blocos PHP
        stripped = strip_php_strings_and_comments(text)
        stack = []
        pairs = {"}": "{", ")": "(", "]": "["}
        balanced = True
        for c in stripped:
            if c in "{([":
                stack.append(c)
            elif c in "})]":
                if not stack or stack[-1] != pairs[c]:
                    balanced = False
                    break
                stack.pop()
        if not balanced or stack:
            err(f"Delimitadores desbalanceados em {rel}")

        # Checa funções perigosas
        if dangerous_pattern.search(text):
            err(f"Chamada perigosa detectada em {rel}")

        # Checa namespace PSR-4 em app/ (exceto Views e Helpers.php)
        if str(rel).startswith("app/") and not str(rel).startswith("app/Views/") and pf.name != "Helpers.php":
            expected_ns = "App\\" + "\\".join(rel.parts[1:-1])
            expected_class = pf.stem
            if f"namespace {expected_ns};" not in text:
                err(f"Namespace incorreto em {rel} (esperado: {expected_ns})")
            if not re.search(rf"\b(abstract\s+)?class\s+{re.escape(expected_class)}\b", text):
                err(f"Classe {expected_class} não encontrada em {rel}")

    ok(f"{len(php_files)} arquivos PHP verificados (PSR-4, sintaxe estrutural e segurança).")


def check_routes_and_controllers():
    print("\n2. Verificando rotas x controllers x métodos...")
    routes_text = (ROOT / "config" / "routes.php").read_text(encoding="utf-8")

    # Mapeia imports use App\... as Alias
    imports = {}
    for m in re.finditer(r"use\s+(App\\[A-Za-z0-9_\\]+)(?:\s+as\s+([A-Za-z0-9_]+))?;", routes_text):
        fqcn = m.group(1)
        alias = m.group(2) or fqcn.split("\\")[-1]
        imports[alias] = fqcn

    route_matches = re.findall(
        r"\$router->(get|post)\(\s*'([^']+)'\s*,\s*\[([A-Za-z0-9_]+)::class\s*,\s*'([^']+)'\]\s*\)",
        routes_text,
    )
    if len(route_matches) < 40:
        err(f"Número de rotas abaixo do esperado: {len(route_matches)}")

    for method, path, ctrl_alias, action in route_matches:
        fqcn = imports.get(ctrl_alias)
        if not fqcn:
            err(f"Controller não importado em routes.php: {ctrl_alias} ({method} {path})")
            continue
        rel_path = "app/" + fqcn[len("App\\"):].replace("\\", "/") + ".php"
        ctrl_file = ROOT / rel_path
        if not ctrl_file.is_file():
            err(f"Arquivo de controller inexistente: {rel_path}")
            continue
        ctrl_code = ctrl_file.read_text(encoding="utf-8")
        if not re.search(rf"public\s+function\s+{re.escape(action)}\s*\(", ctrl_code):
            err(f"Método público {ctrl_alias}::{action}() ausente em {rel_path}")

    ok(f"{len(route_matches)} rotas validadas com controllers e métodos existentes.")


def check_views_and_csrf():
    print("\n3. Verificando views referenciadas, proteção CSRF e LGPD...")
    ctrl_files = list((ROOT / "app" / "Controllers").rglob("*.php")) + [ROOT / "app" / "Core" / "Controller.php", ROOT / "app" / "Core" / "Router.php"]
    view_refs = set()
    for cf in ctrl_files:
        txt = cf.read_text(encoding="utf-8")
        for m in re.finditer(r"(?:render|renderAdmin)\(\s*'([^']+)'", txt):
            view_refs.add(m.group(1))

    for v in sorted(view_refs):
        vp = ROOT / "app" / "Views" / (v + ".php")
        if not vp.is_file():
            err(f"View referenciada não encontrada: app/Views/{v}.php")

    ok(f"{len(view_refs)} views referenciadas pelos controllers existem.")

    # Verifica CSRF em todos os <form method="POST">
    view_files = list((ROOT / "app" / "Views").rglob("*.php"))
    post_forms = 0
    for vf in view_files:
        txt = vf.read_text(encoding="utf-8")
        for m in re.finditer(r"<form\b[^>]*method\s*=\s*['\"]POST['\"][^>]*>(.*?)</form>", txt, re.IGNORECASE | re.DOTALL):
            post_forms += 1
            body = m.group(1)
            if "csrf_field()" not in body:
                err(f"Formulário POST sem csrf_field() em {vf.relative_to(ROOT)}")

    ok(f"{post_forms} formulários POST auditados — 100% protegidos com CSRF.")

    # Verifica LGPD nos formulários públicos
    public_lead_views = ["site/home.php", "site/contact.php", "site/sell.php", "site/appraisal.php", "site/property_detail.php"]
    for pv in public_lead_views:
        txt = (ROOT / "app" / "Views" / pv).read_text(encoding="utf-8")
        if 'name="lgpd_consent"' not in txt:
            err(f"Consentimento LGPD ausente em app/Views/{pv}")
    ok("Consentimento explícito LGPD presente em todos os formulários públicos.")


def check_sql_schema_and_seed():
    print("\n4. Validando schema MySQL (26 tabelas) e seed em motor SQLite com Foreign Keys...")
    schema_sql = (ROOT / "database" / "schema.sql").read_text(encoding="utf-8")
    seed_sql = (ROOT / "database" / "seed.sql").read_text(encoding="utf-8")

    expected_tables = [
        "roles", "permissions", "role_permissions", "users", "brokers",
        "cities", "neighborhoods", "property_types", "property_features",
        "properties", "property_images", "property_feature_rel",
        "lead_status", "leads", "lead_interactions", "lead_tasks",
        "lead_attachments", "property_visits", "property_proposals",
        "website_pages", "website_settings", "seo_metadata", "seo_redirects",
        "contact_messages", "activity_logs", "login_attempts",
    ]
    for tbl in expected_tables:
        if f"CREATE TABLE IF NOT EXISTS `{tbl}`" not in schema_sql:
            err(f"Tabela esperada ausente no schema.sql: {tbl}")
    ok(f"Todas as {len(expected_tables)} tabelas normalizadas existem em database/schema.sql.")

    # Converte DDL MySQL -> SQLite para testar integridade referencial real dos INSERTs do seed.sql
    def mysql_to_sqlite(sql: str) -> str:
        lines = []
        for line in sql.splitlines():
            s = line.strip()
            if s.startswith("SET ") or s.startswith("--"):
                continue
            # Remove índices inline KEY `...` (...)
            if re.match(r"^(UNIQUE\s+)?KEY\s+`", s):
                continue
            lines.append(line)
        s = "\n".join(lines)
        # Substitui colunas auto increment
        s = re.sub(r"\b(?:BIG)?INT\s+UNSIGNED\s+NOT\s+NULL\s+AUTO_INCREMENT", "INTEGER", s)
        s = re.sub(r"\b(?:TINY|SMALL|BIG)?INT(?:\(\d+\))?(?:\s+UNSIGNED)?", "INTEGER", s)
        s = re.sub(r"\bENUM\([^)]+\)", "TEXT", s)
        s = re.sub(r"\bLONGTEXT\b", "TEXT", s)
        s = re.sub(r"\bJSON\b", "TEXT", s)
        s = re.sub(r"\bDECIMAL\([^)]+\)", "REAL", s)
        s = re.sub(r"\bON UPDATE CURRENT_TIMESTAMP\b", "", s)
        s = re.sub(r"\)\s*ENGINE=InnoDB[^;]*;", ");", s)
        # Remove vírgulas pendentes antes de )
        s = re.sub(r",(\s*\n\s*\))", r"\1", s)
        # Remove PRIMARY KEY (`id`) redundante se id já é INTEGER? Mantém PRIMARY KEY!
        return s

    def seed_to_sqlite(sql: str) -> str:
        sql = re.sub(r"^SET\s+.*?;", "", sql, flags=re.MULTILINE)
        sql = re.sub(r"\s+ON DUPLICATE KEY UPDATE\s+.*?;", ";", sql, flags=re.DOTALL)
        sql = sql.replace("INSERT IGNORE INTO", "INSERT OR IGNORE INTO")
        sql = sql.replace("NOW()", "CURRENT_TIMESTAMP")
        sql = re.sub(r"DATE_SUB\(CURRENT_TIMESTAMP,\s*INTERVAL\s+(\d+)\s+HOUR\)", r"datetime('now', '-\1 hours')", sql)
        sql = re.sub(r"DATE_SUB\(CURRENT_TIMESTAMP,\s*INTERVAL\s+(\d+)\s+DAY\)", r"datetime('now', '-\1 days')", sql)
        sql = re.sub(r"DATE_ADD\(CURRENT_TIMESTAMP,\s*INTERVAL\s+(\d+)\s+HOUR\)", r"datetime('now', '+\1 hours')", sql)
        sql = re.sub(r"DATE_ADD\(CURRENT_TIMESTAMP,\s*INTERVAL\s+(\d+)\s+DAY\)", r"datetime('now', '+\1 days')", sql)
        # Escape MySQL \' para SQLite ''
        sql = sql.replace("\\'", "''")
        return sql

    conn = sqlite3.connect(":memory:")
    conn.execute("PRAGMA foreign_keys = ON;")
    try:
        conn.executescript(mysql_to_sqlite(schema_sql))
        ok("Schema DDL executado integralmente com Foreign Keys ativas.")
    except Exception as exc:
        err(f"Falha ao executar DDL traduzido: {exc}")
        return

    try:
        conn.executescript(seed_to_sqlite(seed_sql))
        fk_violations = conn.execute("PRAGMA foreign_key_check;").fetchall()
        if fk_violations:
            err(f"Violações de Foreign Key no seed.sql: {fk_violations}")
        else:
            ok("Seed SQL executado integralmente com 0 violações de Foreign Key.")

        counts = {}
        for tbl in ["roles", "permissions", "role_permissions", "users", "brokers", "cities", "neighborhoods",
                    "property_types", "property_features", "lead_status", "website_settings", "website_pages",
                    "seo_metadata", "properties", "property_images", "leads"]:
            counts[tbl] = conn.execute(f"SELECT COUNT(*) FROM {tbl}").fetchone()[0]
        ok("Registros populados: " + ", ".join(f"{k}={v}" for k, v in counts.items()))
    except Exception as exc:
        err(f"Falha ao executar seed.sql: {exc}")
    finally:
        conn.close()


def check_assets_and_plesk():
    print("\n5. Verificando assets públicos, imagens do seed e segurança Plesk...")
    required_files = [
        ".env.example",
        ".htaccess.plesk-root.example",
        "public/.htaccess",
        "public/uploads/.htaccess",
        "storage/.htaccess",
        "public/assets/img/logo4.png",
        "public/assets/img/favicon.png",
        "public/assets/img/hero-luxor.jpg",
        "public/assets/img/owner-capture.jpg",
        "public/assets/img/corretor-fernando.webp",
        "public/assets/css/luxor.css",
        "public/assets/css/admin.css",
        "public/assets/js/site.js",
        "public/assets/js/admin.js",
        "docs/INSTALACAO_PLESK.md",
        "docs/ARQUITETURA.md",
    ]
    for rf in required_files:
        if not (ROOT / rf).is_file():
            err(f"Arquivo essencial ausente: {rf}")
    ok(f"Todos os {len(required_files)} arquivos essenciais de assets, segurança e Plesk estão presentes.")

    # Verifica imagens referenciadas no seed.sql
    seed_sql = (ROOT / "database" / "seed.sql").read_text(encoding="utf-8")
    img_paths = set(re.findall(r"'(/uploads/[^']+|/assets/img/[^']+)'", seed_sql))
    for ip in sorted(img_paths):
        if not (ROOT / "public" / ip.lstrip("/")).is_file():
            err(f"Imagem referenciada no seed.sql não encontrada em public/: {ip}")
    ok(f"Todas as {len(img_paths)} imagens referenciadas no seed.sql existem fisicamente em public/.")


def main():
    print("=== VALIDAÇÃO COMPLETA DO SISTEMA LUXOR NEGÓCIOS IMOBILIÁRIOS ===")
    check_php_files()
    check_routes_and_controllers()
    check_views_and_csrf()
    check_sql_schema_and_seed()
    check_assets_and_plesk()

    print("\n=== RESUMO ===")
    print(f"Passaram: {len(PASSED)} | Avisos: {len(WARNINGS)} | Erros: {len(ERRORS)}")
    if ERRORS:
        sys.exit(1)
    print("SUCESSO TOTAL: Sistema validado sem erros.")


if __name__ == "__main__":
    main()
