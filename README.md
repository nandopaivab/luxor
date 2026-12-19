# LUXOR — Negócios Imobiliários

Sistema imobiliário completo desenvolvido em **PHP 8.2+ (MVC)**, **MySQL 8 / MariaDB (PDO)**, **HTML5**, **CSS3**, **JavaScript** e **Bootstrap 5**, pronto para hospedagem compartilhada ou VPS com **Plesk**.

- **Empresa:** Luxor Empreendimentos Imobiliários (`CRECI/ES 12.242-J`)
- **Assinatura Institucional:** LUXOR — NEGÓCIOS IMOBILIÁRIOS
- **Frase Institucional:** *"Seu patrimônio merece uma representação à altura."*
- **Corretor Responsável:** Fernando Paiva Bezerra (`CRECI/ES 11880-F`)
- **Contato:** `(27) 9.9696-8825` | `contato@imoveisluxor.com.br`

## Principais Módulos

- **Site Institucional Completo (12 páginas + 6 páginas locais de SEO):** Home, Sobre, Comprar, Alugar (configurável), Vender Meu Imóvel (com upload de fotos), Avaliação de Imóveis, Destaques, Detalhe do Imóvel, Contato, Política de Privacidade, Política de Cookies, Termos de Uso e guias locais (Vitória, Praia do Canto, Jardim Camburi, Vila Velha, Guarapari e Avaliação em Vitória).
- **Gestão de Imóveis:** CRUD completo, códigos internos, slugs amigáveis, galeria com conversão automática WebP, foto principal, vídeo/tour virtual, mapa, características, status, publicação/despublicação e SEO individual.
- **CRM Integrado com Kanban:** Captura automática de todos os formulários e WhatsApp + parâmetros UTM, 8 etapas comerciais em quadro Kanban drag-and-drop, distribuição entre corretores, interações, visitas, propostas, tarefas de retorno e alerta de leads sem atendimento.
- **Painel de Indicadores e Relatórios:** Gráficos em tempo real, taxa de conversão, desempenho por corretor e exportação em CSV e Excel (`.xls`).
- **SEO Técnico e IA:** URLs amigáveis, canonical, Open Graph, Schema.org (`RealEstateAgent`, `Apartment`, `House`, `Residence`, `BreadcrumbList`), redirecionamentos 301, `/sitemap.xml`, `/robots.txt` e `/llms.txt`, além de integrações configuráveis (Search Console, GA4, GTM, Meta Pixel).
- **Segurança, RBAC e LGPD:** `password_hash`, PDO prepared statements, CSRF, XSS, rate limiting de login, perfis Administrador/Gerente/Corretor, logs de auditoria e backup SQL integrado.

## Documentação

- [Guia de Instalação no Plesk](docs/INSTALACAO_PLESK.md)
- [Arquitetura Técnica](docs/ARQUITETURA.md)
