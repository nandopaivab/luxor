-- ==============================================================================
-- LUXOR NEGÓCIOS IMOBILIÁRIOS — DADOS INICIAIS (SEED)
-- Senha inicial dos usuários de implantação: password
-- IMPORTANTE: Altere as senhas imediatamente após o primeiro login no painel
-- ou execute: php scripts/set_password.php <email> <nova_senha>
-- ==============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------------------------
-- 1. PERFIS DE ACESSO
-- ------------------------------------------------------------------------------
INSERT INTO `roles` (`id`, `slug`, `name`, `description`) VALUES
(1, 'admin', 'Administrador', 'Acesso total a todos os módulos, usuários, configurações, SEO e backups.'),
(2, 'manager', 'Gerente', 'Acompanhamento completo de imóveis, CRM, leads, relatórios e desempenho da equipe.'),
(3, 'broker', 'Corretor', 'Gestão dos próprios leads, interações, visitas, propostas e imóveis autorizados.')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `description` = VALUES(`description`);

-- ------------------------------------------------------------------------------
-- 2. PERMISSÕES GRANULARES
-- ------------------------------------------------------------------------------
INSERT INTO `permissions` (`id`, `slug`, `name`, `module`) VALUES
(1,  'dashboard.view',     'Visualizar painel e indicadores',       'dashboard'),
(2,  'properties.view',    'Visualizar imóveis',                    'properties'),
(3,  'properties.create',  'Cadastrar imóveis',                     'properties'),
(4,  'properties.edit',    'Editar imóveis',                        'properties'),
(5,  'properties.delete',  'Excluir imóveis',                       'properties'),
(6,  'properties.publish', 'Publicar e despublicar imóveis',        'properties'),
(7,  'crm.view_all',       'Visualizar todos os leads do CRM',      'crm'),
(8,  'crm.view_own',       'Visualizar leads atribuídos',           'crm'),
(9,  'crm.create',         'Cadastrar leads manualmente',           'crm'),
(10, 'crm.edit',           'Editar leads, etapas e interações',     'crm'),
(11, 'crm.assign',         'Distribuir leads entre corretores',     'crm'),
(12, 'crm.delete',         'Excluir leads',                         'crm'),
(13, 'crm.export',         'Exportar leads em CSV/Excel',           'crm'),
(14, 'users.manage',       'Gerenciar usuários e corretores',       'users'),
(15, 'pages.manage',       'Gerenciar páginas institucionais',      'pages'),
(16, 'seo.manage',         'Gerenciar SEO e redirecionamentos 301', 'seo'),
(17, 'settings.manage',    'Alterar configurações do sistema',      'settings'),
(18, 'reports.view',       'Acessar relatórios e desempenho',       'reports'),
(19, 'logs.view',          'Consultar logs de auditoria',           'logs'),
(20, 'backup.manage',      'Gerar e baixar backups do banco',       'backup')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `module` = VALUES(`module`);

-- Permissões do Administrador (todas)
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 1, `id` FROM `permissions`;

-- Permissões do Gerente
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(2, 1), (2, 2), (2, 3), (2, 4), (2, 6),
(2, 7), (2, 8), (2, 9), (2, 10), (2, 11), (2, 13),
(2, 15), (2, 16), (2, 18);

-- Permissões do Corretor
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(3, 1), (3, 2), (3, 3), (3, 4),
(3, 8), (3, 9), (3, 10);

-- ------------------------------------------------------------------------------
-- 3. USUÁRIOS E CORRETORES INICIAIS
-- Hash bcrypt correspondente à senha inicial temporária: password
-- ------------------------------------------------------------------------------
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password_hash`, `phone`, `avatar`, `is_active`) VALUES
(1, 1, 'Fernando Paiva Bezerra', 'admin@imoveisluxor.com.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '(27) 9.9696-8825', '/assets/img/corretor-fernando.webp', 1),
(2, 2, 'Gerência Comercial Luxor', 'gerencia@imoveisluxor.com.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '(27) 9.9696-8825', NULL, 1),
(3, 3, 'Consultor Patrimonial (Demo)', 'corretor@imoveisluxor.com.br', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '(27) 9.9696-8825', NULL, 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `brokers` (`id`, `user_id`, `creci`, `whatsapp`, `specialty`, `bio`, `photo`, `commission_rate`, `is_featured`, `is_active`) VALUES
(1, 1, 'CRECI/ES 11880-F', '5527996968825', 'Imóveis de Alto Padrão, Áreas Nobres e Captação Exclusiva', 'Diretor e Corretor Responsável da Luxor Negócios Imobiliários (CRECI/ES 12.242-J). Especialista em representação patrimonial, avaliação mercadológica e negociações reservadas na Grande Vitória e litoral capixaba.', '/assets/img/corretor-fernando.webp', 5.00, 1, 1),
(2, 3, 'CRECI/ES 00000-F (DEMO)', '5527996968825', 'Atendimento a Compradores e Investidores (Perfil Demonstrativo)', 'Perfil demonstrativo para testes de distribuição de leads e controle de permissões do perfil Corretor.', NULL, 4.00, 0, 1)
ON DUPLICATE KEY UPDATE `creci` = VALUES(`creci`), `whatsapp` = VALUES(`whatsapp`);

-- ------------------------------------------------------------------------------
-- 4. CIDADES E BAIRROS
-- ------------------------------------------------------------------------------
INSERT INTO `cities` (`id`, `name`, `slug`, `state`, `uf`, `is_active`) VALUES
(1, 'Vitória', 'vitoria', 'Espírito Santo', 'ES', 1),
(2, 'Vila Velha', 'vila-velha', 'Espírito Santo', 'ES', 1),
(3, 'Guarapari', 'guarapari', 'Espírito Santo', 'ES', 1),
(4, 'Serra', 'serra', 'Espírito Santo', 'ES', 1),
(5, 'Camaçari', 'camacari', 'Bahia', 'BA', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `neighborhoods` (`id`, `city_id`, `name`, `slug`, `is_active`) VALUES
(1,  1, 'Praia do Canto', 'praia-do-canto', 1),
(2,  1, 'Enseada do Suá', 'enseada-do-sua', 1),
(3,  1, 'Jardim Camburi', 'jardim-camburi', 1),
(4,  1, 'Mata da Praia', 'mata-da-praia', 1),
(5,  1, 'Pontal de Camburi', 'pontal-de-camburi', 1),
(6,  1, 'Ilha do Boi', 'ilha-do-boi', 1),
(7,  1, 'Ilha do Frade', 'ilha-do-frade', 1),
(8,  1, 'Barro Vermelho', 'barro-vermelho', 1),
(9,  2, 'Praia da Costa', 'praia-da-costa', 1),
(10, 2, 'Itapuã', 'itapua', 1),
(11, 2, 'Praia de Itaparica', 'praia-de-itaparica', 1),
(12, 2, 'Interlagos', 'interlagos', 1),
(13, 3, 'Enseada Azul', 'enseada-azul', 1),
(14, 3, 'Praia do Morro', 'praia-do-morro', 1),
(15, 3, 'Meaípe', 'meaipe', 1),
(16, 4, 'Manguinhos', 'manguinhos', 1),
(17, 5, 'Vila de Abrantes (Abrantes)', 'vila-de-abrantes-abrantes', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ------------------------------------------------------------------------------
-- 5. TIPOS DE IMÓVEIS
-- ------------------------------------------------------------------------------
INSERT INTO `property_types` (`id`, `name`, `slug`, `schema_type`, `sort_order`, `is_active`) VALUES
(1, 'Apartamento', 'apartamento', 'Apartment', 1, 1),
(2, 'Cobertura', 'cobertura', 'Apartment', 2, 1),
(3, 'Casa de Alto Padrão', 'casa', 'House', 3, 1),
(4, 'Casa em Condomínio', 'casa-em-condominio', 'SingleFamilyResidence', 4, 1),
(5, 'Terreno', 'terreno', 'Residence', 5, 1),
(6, 'Terreno em Condomínio', 'terreno-em-condominio', 'Residence', 6, 1),
(7, 'Sala / Imóvel Comercial', 'comercial', 'Place', 7, 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `schema_type` = VALUES(`schema_type`);

-- ------------------------------------------------------------------------------
-- 6. CARACTERÍSTICAS E DIFERENCIAIS
-- ------------------------------------------------------------------------------
INSERT INTO `property_features` (`id`, `name`, `slug`, `icon`, `category`) VALUES
(1,  'Frente para o Mar', 'frente-mar', 'bi-water', 'localizacao'),
(2,  'Vista Panorâmica', 'vista-panoramica', 'bi-binoculars', 'localizacao'),
(3,  'Piscina Privativa', 'piscina-privativa', 'bi-droplet', 'lazer'),
(4,  'Varanda Gourmet', 'varanda-gourmet', 'bi-cup-hot', 'lazer'),
(5,  'Condomínio Fechado', 'condominio-fechado', 'bi-shield-check', 'seguranca'),
(6,  'Segurança 24h', 'seguranca-24h', 'bi-shield-lock', 'seguranca'),
(7,  'Mobiliado / Semimobiliado', 'mobiliado', 'bi-house-check', 'acabamento'),
(8,  'Automação Residencial', 'automacao', 'bi-cpu', 'tecnologia'),
(9,  'Elevador Privativo', 'elevador-privativo', 'bi-building-up', 'privacidade'),
(10, 'Aceita Financiamento', 'aceita-financiamento', 'bi-bank', 'negociacao'),
(11, 'Aceita Permuta', 'aceita-permuta', 'bi-arrow-left-right', 'negociacao'),
(12, 'Exclusividade Luxor', 'exclusivo-luxor', 'bi-gem', 'negociacao'),
(13, 'Área de Lazer Completa', 'lazer-completo', 'bi-stars', 'lazer'),
(14, 'Pé-direito Duplo', 'pe-direito-duplo', 'bi-arrows-expand', 'acabamento')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ------------------------------------------------------------------------------
-- 7. ETAPAS COMERCIAIS DO CRM (KANBAN)
-- ------------------------------------------------------------------------------
INSERT INTO `lead_status` (`id`, `slug`, `name`, `color`, `sort_order`, `is_final`, `is_converted`, `is_lost`) VALUES
(1, 'novo-lead',            'Novo lead',            '#D4AF37', 1, 0, 0, 0),
(2, 'primeiro-contato',     'Primeiro contato',     '#60A5FA', 2, 0, 0, 0),
(3, 'em-atendimento',       'Em atendimento',       '#38BDF8', 3, 0, 0, 0),
(4, 'visita-agendada',      'Visita agendada',      '#A78BFA', 4, 0, 0, 0),
(5, 'proposta-apresentada', 'Proposta apresentada', '#F59E0B', 5, 0, 0, 0),
(6, 'em-negociacao',        'Em negociação',        '#FB923C', 6, 0, 0, 0),
(7, 'convertido',           'Convertido',           '#22C55E', 7, 1, 1, 0),
(8, 'perdido',              'Perdido',              '#EF4444', 8, 1, 0, 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `color` = VALUES(`color`), `sort_order` = VALUES(`sort_order`);

-- ------------------------------------------------------------------------------
-- 8. CONFIGURAÇÕES DO SITE (WEBSITE_SETTINGS)
-- ------------------------------------------------------------------------------
INSERT INTO `website_settings` (`setting_key`, `setting_value`, `setting_group`, `label`, `field_type`) VALUES
('company_name', 'LUXOR — Negócios Imobiliários', 'general', 'Nome Institucional', 'text'),
('company_legal_name', 'Luxor Empreendimentos Imobiliários', 'general', 'Razão Social', 'text'),
('company_creci', 'CRECI/ES 12.242-J', 'general', 'Registro CRECI', 'text'),
('company_tagline', 'Seu patrimônio merece uma representação à altura.', 'general', 'Frase Institucional', 'text'),
('company_phone', '(27) 9.9696-8825', 'contact', 'Telefone Principal', 'text'),
('company_whatsapp', '5527996968825', 'contact', 'Número WhatsApp (somente dígitos com DDI 55)', 'text'),
('whatsapp_default_message', 'Olá, encontrei a Luxor Negócios Imobiliários no site e gostaria de obter mais informações.', 'contact', 'Mensagem Padrão do WhatsApp', 'textarea'),
('company_email', 'contato@imoveisluxor.com.br', 'contact', 'E-mail Comercial', 'email'),
('company_address', 'Vitória — Espírito Santo', 'contact', 'Endereço / Sede', 'text'),
('company_city', 'Vitória', 'contact', 'Cidade Sede', 'text'),
('company_state', 'ES', 'contact', 'UF', 'text'),
('company_hours', 'Segunda a Sexta: 08h30 às 18h30 | Sábado: Atendimento com hora marcada', 'contact', 'Horário de Atendimento', 'text'),
('social_instagram', 'https://www.instagram.com/imoveisluxorbr', 'social', 'Instagram URL', 'url'),
('social_youtube', 'https://www.youtube.com/@ImoveisLuxor', 'social', 'YouTube URL', 'url'),
('social_linkedin', '', 'social', 'LinkedIn URL', 'url'),
('social_facebook', '', 'social', 'Facebook URL', 'url'),
('enable_rentals', '1', 'modules', 'Habilitar página e filtro de Alugar Imóveis (1 = Sim, 0 = Não)', 'boolean'),
('lead_unattended_hours', '4', 'crm', 'Horas para alertar lead sem atendimento', 'number'),
('seo_site_title', 'LUXOR — Negócios Imobiliários | Imóveis de Alto Padrão no Espírito Santo', 'seo', 'Título SEO Padrão', 'text'),
('seo_site_description', 'Representação patrimonial, venda e avaliação de imóveis de alto padrão em Vitória, Vila Velha, Guarapari e Espírito Santo. CRECI/ES 12.242-J.', 'seo', 'Meta Description Padrão', 'textarea'),
('google_search_console', '', 'integrations', 'Google Search Console (código meta google-site-verification)', 'text'),
('google_analytics_id', '', 'integrations', 'Google Analytics 4 (Measurement ID — ex: G-XXXXXXXXXX)', 'text'),
('google_tag_manager_id', '', 'integrations', 'Google Tag Manager (Container ID — ex: GTM-XXXXXXX)', 'text'),
('meta_pixel_id', '', 'integrations', 'Meta Pixel ID', 'text')
ON DUPLICATE KEY UPDATE `label` = VALUES(`label`);

-- ------------------------------------------------------------------------------
-- 9. PÁGINAS INSTITUCIONAIS, LEGAIS E SEO LOCAL
-- ------------------------------------------------------------------------------
INSERT INTO `website_pages` (`id`, `slug`, `title`, `subtitle`, `page_type`, `hero_image`, `content_html`, `city_filter`, `neighborhood_filter`, `purpose_filter`, `type_filter`, `is_published`, `is_system`) VALUES
(1, 'sobre', 'Sobre a Luxor Negócios Imobiliários', 'Representação patrimonial, estratégia comercial e atendimento reservado para quem valoriza o próprio patrimônio.', 'institutional', '/assets/img/owner-capture.jpg',
'<h2>Representação Patrimonial com Rigor e Elegância</h2>
<p>A <strong>LUXOR — Negócios Imobiliários</strong> (<em>Luxor Empreendimentos Imobiliários — CRECI/ES 12.242-J</em>) atua no mercado imobiliário capixaba com foco em imóveis selecionados, avaliação criteriosa e condução segura de cada etapa da negociação.</p>
<p>Acreditamos que vender ou adquirir um imóvel de valor expressivo exige mais do que anúncios genéricos: requer leitura precisa de mercado, apresentação impecável, discrição, qualificação real de interessados e segurança jurídica de ponta a ponta.</p>
<h3>Nossos Pilares de Atuação</h3>
<ul>
  <li><strong>Captação Estruturada:</strong> cada imóvel recebe diagnóstico de precificação, plano de exposição qualificada e narrativa alinhada ao perfil real do comprador.</li>
  <li><strong>Transparência e Credibilidade:</strong> acompanhamento transparente para proprietários, investidores e famílias, com comunicação objetiva e indicadores reais.</li>
  <li><strong>Valorização Patrimonial:</strong> análise comparativa de mercado e curadoria técnica para preservar e potencializar o valor de cada ativo imobiliário.</li>
</ul>',
NULL, NULL, NULL, NULL, 1, 1),

(2, 'politica-de-privacidade', 'Política de Privacidade', 'Compromisso com a transparência, segurança e proteção de dados pessoais em conformidade com a LGPD (Lei nº 13.709/2018).', 'legal', NULL,
'<h2>1. Introdução</h2>
<p>A <strong>LUXOR — Negócios Imobiliários</strong> (Luxor Empreendimentos Imobiliários, CRECI/ES 12.242-J) respeita a privacidade de seus clientes, proprietários, compradores e visitantes. Esta Política de Privacidade explica como coletamos, utilizamos, armazenamos e protegemos seus dados pessoais em conformidade com a Lei Geral de Proteção de Dados Pessoais (LGPD — Lei nº 13.709/2018).</p>
<h2>2. Dados Pessoais Coletados</h2>
<p>Coletamos apenas os dados necessários para prestação de atendimento imobiliário qualificado, incluindo: nome completo, telefone/WhatsApp, endereço de e-mail, informações sobre o imóvel de interesse ou imóvel para venda/avaliação, fotografias voluntariamente enviadas por proprietários, parâmetros de origem de campanha (UTM) e registros de consentimento.</p>
<h2>3. Finalidade do Tratamento</h2>
<ul>
  <li>Responder solicitações de contato, informações sobre imóveis, agendamentos de visitas e propostas;</li>
  <li>Realizar avaliações mercadológicas e captação comercial de imóveis sob autorização do proprietário;</li>
  <li>Organizar o histórico de atendimento em nosso CRM interno com acesso restrito à equipe autorizada;</li>
  <li>Cumprir obrigações legais, regulatórias e de segurança da informação.</li>
</ul>
<h2>4. Compartilhamento e Segurança</h2>
<p>Não vendemos nem comercializamos dados pessoais. O acesso ao sistema administrativo e ao CRM é protegido por autenticação, controle de permissões por perfil, criptografia de senhas e registro de auditoria.</p>
<h2>5. Direitos do Titular</h2>
<p>Você pode solicitar a qualquer momento a confirmação de tratamento, acesso, correção, anonimização ou eliminação de seus dados pessoais pelo e-mail <a href="mailto:contato@imoveisluxor.com.br">contato@imoveisluxor.com.br</a>.</p>',
NULL, NULL, NULL, NULL, 1, 1),

(3, 'politica-de-cookies', 'Política de Cookies', 'Entenda como utilizamos cookies para melhorar sua experiência de navegação e mensuração de desempenho.', 'legal', NULL,
'<h2>1. O que são Cookies?</h2>
<p>Cookies são pequenos arquivos armazenados no seu navegador quando você visita nosso portal. Eles permitem lembrar preferências de navegação, manter a segurança dos formulários e compreender como os visitantes interagem com as páginas de imóveis.</p>
<h2>2. Tipos de Cookies Utilizados</h2>
<ul>
  <li><strong>Cookies Essenciais:</strong> indispensáveis para funcionamento do site, proteção CSRF contra envios indevidos e gestão de sessão.</li>
  <li><strong>Cookies de Preferências e Origem:</strong> armazenam sua escolha de consentimento de cookies e identificam a origem de campanhas para qualificar o atendimento.</li>
  <li><strong>Cookies Analíticos e de Marketing (opcionais):</strong> ativados mediante consentimento para mensuração de audiência (como Google Analytics 4, Google Tag Manager e Meta Pixel, quando configurados).</li>
</ul>
<h2>3. Como Gerenciar Cookies</h2>
<p>Você pode revisar suas preferências a qualquer momento utilizando o botão de configuração de cookies no rodapé do site ou ajustando diretamente as permissões do seu navegador.</p>',
NULL, NULL, NULL, NULL, 1, 1),

(4, 'termos-de-uso', 'Termos de Uso', 'Condições gerais para utilização do portal institucional e catálogo de imóveis da Luxor Negócios Imobiliários.', 'legal', NULL,
'<h2>1. Aceitação dos Termos</h2>
<p>Ao acessar e navegar no portal da <strong>LUXOR — Negócios Imobiliários</strong>, o usuário concorda com as disposições destes Termos de Uso.</p>
<h2>2. Informações sobre Imóveis</h2>
<p>Os valores, disponibilidades, taxas de condomínio, IPTU, metragens e condições comerciais exibidos no site são fornecidos pelos proprietários ou incorporadores e podem sofrer alterações sem aviso prévio. A confirmação definitiva ocorre no atendimento formal junto ao corretor responsável.</p>
<h2>3. Propriedade Intelectual</h2>
<p>A logomarca Luxor, textos editoriais, layout, fotografias produzidas pela imobiliária e elementos visuais são protegidos por direitos autorais, sendo vedada a reprodução comercial sem autorização prévia.</p>
<h2>4. Responsabilidades do Usuário</h2>
<p>O usuário compromete-se a fornecer informações verídicas nos formulários de contato, avaliação e captação de imóveis, abstendo-se de enviar conteúdos ilícitos ou tentar comprometer a segurança da plataforma.</p>',
NULL, NULL, NULL, NULL, 1, 1),

(5, 'imoveis-de-luxo-em-vitoria-es', 'Imóveis de Luxo em Vitória ES', 'Curadoria patrimonial na capital capixaba: imóveis exclusivos na Praia do Canto, Enseada do Suá, Mata da Praia, Ilha do Boi e Pontal de Camburi.', 'local_seo', '/assets/img/hero-luxor.jpg',
'<h2>O Mercado de Alto Padrão em Vitória — ES</h2>
<p>Vitória reúne alguns dos endereços residenciais mais desejados do Sudeste, combinando vista permanente para o mar, infraestrutura urbana consolidada e liquidez patrimonial. Regiões como <strong>Praia do Canto</strong>, <strong>Ilha do Boi</strong>, <strong>Ilha do Frade</strong>, <strong>Mata da Praia</strong>, <strong>Enseada do Suá</strong> e <strong>Pontal de Camburi</strong> concentram empreendimentos de arquitetura autoral, terrenos raros e residências exclusivas.</p>
<h3>Por que contar com assessoria especializada na capital?</h3>
<p>No segmento de luxo, cada unidade possui variáveis únicas: insolação, vista definitiva, planta, padrão construtivo, documentação e posicionamento real de preço por metro quadrado. A <strong>Luxor Negócios Imobiliários</strong> oferece atendimento consultivo tanto para compradores exigentes quanto para proprietários que buscam venda reservada e valorização patrimonial em Vitória.</p>',
'Vitória', NULL, 'venda', NULL, 1, 0),

(6, 'apartamentos-a-venda-na-praia-do-canto', 'Apartamentos à Venda na Praia do Canto', 'Endereços nobres no coração de Vitória: sofisticação, gastronomia, conveniência a pé e alta liquidez imobiliária.', 'local_seo', '/assets/img/hero-luxor.jpg',
'<h2>Viver e Investir na Praia do Canto</h2>
<p>A <strong>Praia do Canto</strong> é referência histórica de qualidade de vida em Vitória. Com ruas arborizadas, proximidade da Praça dos Namorados, Iate Clube do Espírito Santo, boutiques, restaurantes autorais e serviços de alto nível, o bairro apresenta demanda consistente para apartamentos amplos, coberturas e plantas contemporâneas de 3 e 4 suítes.</p>
<h3>Atendimento sob medida para compradores e proprietários</h3>
<p>Se você busca um apartamento na Praia do Canto ou deseja posicionar seu imóvel no bairro com estratégia profissional, nossa equipe realiza curadoria discreta e avaliação baseada em transações reais da região.</p>',
'Vitória', 'Praia do Canto', 'venda', 'apartamento', 1, 0),

(7, 'imoveis-em-jardim-camburi', 'Imóveis em Jardim Camburi', 'Infraestrutura completa, proximidade da Orla de Camburi e excelente valorização em um dos bairros mais dinâmicos de Vitória.', 'local_seo', '/assets/img/hero-luxor.jpg',
'<h2>Jardim Camburi: Conveniência e Liquidez em Vitória</h2>
<p>Maior e um dos mais completos bairros de Vitória, <strong>Jardim Camburi</strong> destaca-se pela combinação de ruas planas, escolas tradicionais, polos gastronômicos, acesso facilitado ao aeroporto e proximidade imediata da Praia de Camburi e do Parque da Fazendinha.</p>
<h3>Oportunidades residenciais e patrimoniais</h3>
<p>A Luxor acompanha de perto os lançamentos e apartamentos prontos de maior padrão em Jardim Camburi, selecionando unidades bem posicionadas, com documentação regular e forte potencial de preservação de capital.</p>',
'Vitória', 'Jardim Camburi', 'venda', NULL, 1, 0),

(8, 'casas-a-venda-em-vila-velha', 'Casas e Imóveis à Venda em Vila Velha', 'Condomínios horizontais, terrenos nobres e apartamentos frente-mar na Praia da Costa, Itapuã, Itaparica e Interlagos.', 'local_seo', '/assets/img/hero-luxor.jpg',
'<h2>Alto Padrão no Litoral de Vila Velha</h2>
<p><strong>Vila Velha</strong> oferece uma rara diversidade para quem deseja morar perto do mar ou construir em condomínio fechado de alto nível. Da sofisticação consolidada da <strong>Praia da Costa</strong> e <strong>Itapuã</strong> aos lotes amplos em condomínios horizontais como o <strong>Jardins Veneza em Interlagos</strong>, o município atrai famílias e investidores de todo o estado.</p>
<h3>Segurança na compra e na venda</h3>
<p>Nossa equipe analisa documentação, convenções de condomínio, potencial construtivo e comparativos reais de mercado para que sua decisão em Vila Velha seja segura e estratégica.</p>',
'Vila Velha', NULL, 'venda', NULL, 1, 0),

(9, 'imoveis-de-alto-padrao-em-guarapari', 'Imóveis de Alto Padrão em Guarapari', 'Residências de veraneio, apartamentos frente-mar e ativos exclusivos na Enseada Azul, Praia do Morro e Meaípe.', 'local_seo', '/assets/img/hero-luxor.jpg',
'<h2>Guarapari: Exclusividade Litorânea no Espírito Santo</h2>
<p>Conhecida internacionalmente por suas praias de águas claras e atmosfera acolhedora, <strong>Guarapari</strong> consolidou um mercado próprio de alto padrão, especialmente na <strong>Enseada Azul</strong> (Peracanga, Bacutia e Guaibura), <strong>Praia do Morro</strong> e <strong>Meaípe</strong>.</p>
<h3>Curadoria para segunda residência ou investimento</h3>
<p>A Luxor auxilia proprietários e compradores em Guarapari com foco em imóveis bem localizados, vista privilegiada, liquidez sazonal e segurança jurídica integral.</p>',
'Guarapari', NULL, 'venda', NULL, 1, 0),

(10, 'avaliacao-de-imoveis-em-vitoria', 'Avaliação de Imóveis em Vitória', 'Precificação estratégica fundamentada em dados reais de mercado para vender seu imóvel no tempo certo e sem subvalorizar seu patrimônio.', 'local_seo', '/assets/img/owner-capture.jpg',
'<h2>Quanto vale realmente o seu imóvel em Vitória?</h2>
<p>Definir o valor correto de comercialização é a decisão mais determinante em uma venda imobiliária. Um preço desconectado da realidade paralisa visitas e desgasta o ativo no mercado; já uma subavaliação gera perda patrimonial direta.</p>
<h3>Metodologia Luxor de Avaliação Mercadológica</h3>
<ul>
  <li>Análise comparativa de ofertas concorrentes e valores efetivos de fechamento no mesmo bairro e padrão;</li>
  <li>Ponderação de diferenciais arquitetônicos: andar, posição solar, vista, reforma, vagas e área de lazer;</li>
  <li>Estratégia personalizada de posicionamento, produção visual e qualificação de compradores.</li>
</ul>
<p>Solicite uma avaliação confidencial diretamente pela nossa página de <a href="/avaliacao-de-imoveis">Avaliação de Imóveis</a> ou fale com nosso diretor responsável via WhatsApp.</p>',
'Vitória', NULL, 'venda', NULL, 1, 0)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- SEO Metadata para páginas
INSERT INTO `seo_metadata` (`entity_type`, `entity_id`, `meta_title`, `meta_description`, `robots`, `schema_type`) VALUES
('page', 1, 'Sobre a LUXOR — Negócios Imobiliários | CRECI/ES 12.242-J', 'Conheça a Luxor Negócios Imobiliários em Vitória/ES. Representação patrimonial, atendimento reservado e venda estratégica de imóveis de alto padrão.', 'index, follow', 'AboutPage'),
('page', 2, 'Política de Privacidade e LGPD | LUXOR Negócios Imobiliários', 'Saiba como a Luxor Negócios Imobiliários trata e protege seus dados pessoais conforme a LGPD.', 'index, follow', 'WebPage'),
('page', 3, 'Política de Cookies | LUXOR Negócios Imobiliários', 'Informações sobre o uso de cookies e gestão de privacidade no portal da Luxor Negócios Imobiliários.', 'index, follow', 'WebPage'),
('page', 4, 'Termos de Uso | LUXOR Negócios Imobiliários', 'Termos e condições gerais de uso do portal da Luxor Negócios Imobiliários.', 'index, follow', 'WebPage'),
('page', 5, 'Imóveis de Luxo em Vitória ES | LUXOR Negócios Imobiliários', 'Seleção exclusiva de imóveis de luxo em Vitória ES: Praia do Canto, Ilha do Boi, Mata da Praia e Pontal de Camburi. Atendimento consultivo Luxor.', 'index, follow', 'CollectionPage'),
('page', 6, 'Apartamentos à Venda na Praia do Canto, Vitória ES | LUXOR', 'Encontre apartamentos de alto padrão à venda na Praia do Canto em Vitória ES com assessoria patrimonial da Luxor Negócios Imobiliários.', 'index, follow', 'CollectionPage'),
('page', 7, 'Imóveis em Jardim Camburi, Vitória ES | LUXOR Negócios Imobiliários', 'Imóveis selecionados à venda em Jardim Camburi, Vitória ES. Consultoria especializada para compra, venda e avaliação.', 'index, follow', 'CollectionPage'),
('page', 8, 'Casas e Imóveis à Venda em Vila Velha ES | LUXOR Negócios Imobiliários', 'Casas em condomínio, terrenos nobres e apartamentos frente-mar em Vila Velha ES: Praia da Costa, Itapuã e Interlagos.', 'index, follow', 'CollectionPage'),
('page', 9, 'Imóveis de Alto Padrão em Guarapari ES | LUXOR Negócios Imobiliários', 'Imóveis exclusivos em Guarapari ES: Enseada Azul, Praia do Morro e Meaípe. Curadoria Luxor para moradia ou investimento.', 'index, follow', 'CollectionPage'),
('page', 10, 'Avaliação de Imóveis em Vitória ES | LUXOR Negócios Imobiliários', 'Solicite avaliação profissional do seu imóvel em Vitória ES com análise comparativa de mercado e estratégia de venda Luxor.', 'index, follow', 'Service')
ON DUPLICATE KEY UPDATE `meta_title` = VALUES(`meta_title`);

-- ------------------------------------------------------------------------------
-- 10. IMÓVEIS (Portfólio existente Luxor + 2 registros claramente marcados DEMO)
-- ------------------------------------------------------------------------------
INSERT INTO `properties` (
    `id`, `internal_code`, `title`, `slug`, `subtitle`, `description`, `highlights`,
    `property_type_id`, `purpose`, `price`, `rent_price`, `previous_price`, `price_on_request`,
    `condo_fee`, `iptu_annual`, `built_area`, `land_area`,
    `bedrooms`, `suites`, `bathrooms`, `parking_spaces`,
    `address`, `neighborhood_id`, `city_id`, `state`, `uf`, `zipcode`,
    `latitude`, `longitude`, `video_url`, `badge_label`,
    `is_featured`, `is_published`, `is_demo`, `status`, `broker_id`, `published_at`, `created_by`
) VALUES
(1, 'LUX-005', 'Área Exclusiva no Canal de Camburi', 'area-exclusiva-canal-de-camburi-pontal-de-camburi-vitoria', 'Terreno de esquina com 40m de frente para o canal',
'<p>Terreno de esquina com <strong>717,00 m²</strong> e imponente fachada de 40 metros voltada para o canal de Vitória, em Pontal de Camburi. Uma oportunidade rara tanto para residência autoral de alto padrão quanto para sede corporativa ou investimento estratégico.</p><p>Localização nobre com fácil acesso às principais vias da capital e vista permanente para o canal.</p>',
"Terreno de esquina com 717,00 m²\nFachada de 40 metros voltada para o canal de Vitória\nFrente para o mar / canal de Camburi\nDisponível para venda e locação anual\nAceita veículo como parte de pagamento",
5, 'venda_locacao', NULL, NULL, NULL, 1,
NULL, 1500.00, NULL, 717.00,
0, 0, 0, 0,
'Pontal de Camburi — Canal de Camburi', 5, 1, 'Espírito Santo', 'ES', '29062-000',
-20.2874000, -40.2952000, 'https://www.youtube.com/embed/QqSUzeNzlkY', 'EXCLUSIVO',
1, 1, 0, 'disponivel', 1, NOW(), 1),

(2, 'LUX-008', 'Terreno Exclusivo no Condomínio Jardins Veneza', 'terreno-condominio-jardins-veneza-interlagos-vila-velha', 'Lote de 1.107 m² com área de reserva na lateral e nos fundos',
'<p>Privacidade absoluta e serenidade neste lote excepcionalmente posicionado no prestigiado <strong>Condomínio Jardins Veneza</strong>, em Interlagos, Vila Velha.</p><p>Com generosos <strong>1.107,00 m²</strong>, o terreno faz divisa com área de reserva permanente na lateral esquerda e nos fundos, oferecendo amplitude visual e exclusividade para construir uma residência cinematográfica.</p>',
"1.107,00 m² de área privativa\nReserva permanente na lateral esquerda e fundos\nCondomínio fechado de alto padrão com segurança 24h\nAceita permuta e financiamento bancário",
6, 'venda', 1500000.00, NULL, NULL, 0,
NULL, NULL, NULL, 1107.00,
0, 0, 0, 0,
'Condomínio Jardins Veneza — Interlagos', 12, 2, 'Espírito Santo', 'ES', '29127-000',
-20.4805284, -40.3531694, 'https://www.youtube.com/embed/sFZYkOJG8II', 'EXCLUSIVO',
1, 1, 0, 'disponivel', 1, NOW(), 1),

(3, 'LUX-009', 'Apartamento Mobiliado na Praia de Itapuã — Ed. Dyonizio Ruy', 'apartamento-mobiliado-praia-de-itapua-vila-velha-lux-009', '2 quartos (1 suíte), 82 m² privativos a poucos passos do mar',
'<p>Excelente oportunidade na <strong>Praia de Itapuã</strong>, um dos bairros mais valorizados de Vila Velha. Apartamento no Edifício Dyonizio Ruy com <strong>82,00 m²</strong>, 2 quartos sendo 1 suíte, armários embutidos de alto padrão nos quartos e na cozinha, iluminação natural privilegiada e 1 vaga privativa.</p><p>Condição especial de negociação, pronto para morar ou investir.</p>',
"82,00 m² de área privativa\n2 quartos (1 suíte) e 2 banheiros\nSemimobiliado com marcenaria planejada\n1 vaga de garagem privativa\nAceita financiamento bancário",
1, 'venda', 699000.00, NULL, 850000.00, 0,
430.00, 800.00, 82.00, NULL,
2, 1, 2, 1,
'Edifício Dyonizio Ruy — Praia de Itapuã', 10, 2, 'Espírito Santo', 'ES', '29101-000',
-20.3478000, -40.2869000, NULL, 'OPORTUNIDADE',
1, 1, 0, 'disponivel', 1, NOW(), 1),

(4, 'LUX-010', 'Área de 59.759 m² em Camaçari/BA — Divisa com Alphaville Norte 1', 'area-incorporacao-camacari-vila-de-abrantes-alphaville-lux-010', 'Terreno estratégico para loteamento ou condomínio fechado de alto padrão',
'<p>Ativo imobiliário de grande porte voltado a investidores, incorporadoras e construtoras: área com <strong>59.759,85 m²</strong> em Vila de Abrantes, Camaçari/BA, fazendo divisa direta com o <strong>Alphaville Norte 1</strong>.</p><p>Região em franca expansão com infraestrutura consolidada, topografia favorável e documentação regular pronta para desenvolvimento residencial horizontal.</p>',
"59.759,85 m² de área total\nDivisa direta com Alphaville Norte 1\nIdeal para condomínio fechado ou loteamento\nDocumentação regular pronta para negociação",
5, 'venda', 15000000.00, NULL, NULL, 0,
NULL, NULL, NULL, 59759.85,
0, 0, 0, 0,
'Vila de Abrantes — Divisa Alphaville Norte 1', 17, 5, 'Bahia', 'BA', '42840-000',
-12.8339647, -38.2795926, NULL, 'EXCLUSIVO',
1, 1, 0, 'disponivel', 1, NOW(), 1),

(5, 'DEMO-101', '[DEMONSTRAÇÃO] Apartamento Alto Padrão Frente-Mar na Praia do Canto', 'demonstracao-apartamento-alto-padrao-praia-do-canto', 'Registro demonstrativo do sistema — 4 suítes, 285 m², vista definitiva',
'<p><strong>[REGISTRO DEMONSTRATIVO]</strong> Este imóvel foi cadastrado exclusivamente para demonstração técnica dos filtros, galeria, SEO estruturado (Schema.org Apartment) e integração com o CRM. Pode ser editado ou excluído a qualquer momento no Painel Administrativo.</p><p>Exemplo de apresentação de apartamento de alto padrão na Praia do Canto com 4 suítes, varanda gourmet integrada, elevador privativo e 4 vagas de garagem.</p>',
"[DEMONSTRAÇÃO] 285,00 m² de área privativa\n4 suítes plenas com vista panorâmica\nElevador privativo e automação residencial\n4 vagas de garagem cobertas",
1, 'venda', 4850000.00, NULL, NULL, 0,
2900.00, 6400.00, 285.00, NULL,
4, 4, 5, 4,
'Praia do Canto (Endereço Demonstrativo)', 1, 1, 'Espírito Santo', 'ES', '29055-000',
-20.2976000, -40.2925000, NULL, 'DEMONSTRAÇÃO',
1, 1, 1, 'disponivel', 1, NOW(), 1),

(6, 'DEMO-102', '[DEMONSTRAÇÃO] Residência Contemporânea Vista Mar em Guarapari', 'demonstracao-residencia-contemporanea-enseada-azul-guarapari', 'Registro demonstrativo do sistema — 5 suítes, piscina infinita',
'<p><strong>[REGISTRO DEMONSTRATIVO]</strong> Imóvel fictício criado unicamente para demonstrar o funcionamento de filtros por cidade (Guarapari), tipo Casa de Alto Padrão e dados estruturados Schema.org House. Remova ou substitua por imóveis reais pelo painel administrativo.</p>',
"[DEMONSTRAÇÃO] 520,00 m² construídos em terreno de 800 m²\n5 suítes amplas e piscina com borda infinita\nÁrea gourmet integrada e vista mar",
3, 'venda', 6200000.00, NULL, NULL, 0,
1800.00, 5200.00, 520.00, 800.00,
5, 5, 6, 4,
'Enseada Azul (Endereço Demonstrativo)', 13, 3, 'Espírito Santo', 'ES', '29206-000',
-20.7279000, -40.5315000, NULL, 'DEMONSTRAÇÃO',
1, 1, 1, 'disponivel', 1, NOW(), 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- Fotos dos imóveis
INSERT INTO `property_images` (`property_id`, `file_path`, `alt_text`, `caption`, `is_primary`, `sort_order`) VALUES
(1, '/uploads/imoveis/5/foto1.jpg', 'Área exclusiva no Canal de Camburi em Vitória — vista frontal', 'Vista do Canal de Camburi', 1, 1),
(1, '/uploads/imoveis/5/foto2.jpg', 'Terreno no Canal de Camburi — fachada de 40 metros', 'Fachada de esquina', 0, 2),
(1, '/uploads/imoveis/5/foto3.jpg', 'Área em Pontal de Camburi — localização privilegiada', 'Entorno nobre em Vitória', 0, 3),

(2, '/uploads/imoveis/8/foto1.jpg', 'Terreno no Condomínio Jardins Veneza em Vila Velha', 'Lote de 1.107 m² com reserva', 1, 1),
(2, '/uploads/imoveis/8/foto2.jpg', 'Vista do Condomínio Jardins Veneza — Interlagos', 'Área verde preservada', 0, 2),
(2, '/uploads/imoveis/8/foto3.jpg', 'Condomínio Jardins Veneza — privacidade lateral e fundos', 'Privacidade total', 0, 3),
(2, '/uploads/imoveis/8/foto4.jpg', 'Condomínio Jardins Veneza — infraestrutura de alto padrão', 'Infraestrutura do condomínio', 0, 4),
(2, '/uploads/imoveis/8/foto5.jpg', 'Terreno exclusivo em Interlagos, Vila Velha', 'Vista panorâmica do lote', 0, 5),

(3, '/uploads/imoveis/9/foto1.jpg', 'Apartamento mobiliado na Praia de Itapuã — sala', 'Sala ampla e iluminada', 1, 1),
(3, '/uploads/imoveis/9/foto2.jpg', 'Apartamento Edifício Dyonizio Ruy — ambientes internos', 'Ambiente integrado', 0, 2),
(3, '/uploads/imoveis/9/foto3.jpg', 'Apartamento Praia de Itapuã — cozinha planejada', 'Marcenaria sob medida', 0, 3),
(3, '/uploads/imoveis/9/foto4.jpg', 'Apartamento Praia de Itapuã — suíte', 'Suíte climatizada', 0, 4),
(3, '/uploads/imoveis/9/foto5.jpg', 'Apartamento Praia de Itapuã — segundo dormitório', 'Dormitório completo', 0, 5),

(4, '/uploads/imoveis/10/foto1.jpg', 'Área de 59.759 m² em Camaçari divisa Alphaville Norte 1', 'Vista aérea da área', 1, 1),
(4, '/uploads/imoveis/10/foto2.jpg', 'Terreno para incorporação em Vila de Abrantes Camaçari BA', 'Delimitacão da gleba', 0, 2),
(4, '/uploads/imoveis/10/foto3.jpg', 'Entorno consolidado próximo ao Alphaville Norte 1', 'Acesso e localização', 0, 3),

(5, '/assets/img/owner-capture.jpg', '[DEMONSTRAÇÃO] Apartamento de alto padrão na Praia do Canto', 'Imagem ilustrativa — Registro Demonstrativo', 1, 1),
(6, '/assets/img/hero-luxor.jpg', '[DEMONSTRAÇÃO] Residência contemporânea frente-mar em Guarapari', 'Imagem ilustrativa — Registro Demonstrativo', 1, 1);

-- Características dos imóveis
INSERT IGNORE INTO `property_feature_rel` (`property_id`, `feature_id`) VALUES
(1, 1), (1, 2), (1, 12),
(2, 5), (2, 6), (2, 10), (2, 11), (2, 12),
(3, 1), (3, 7), (3, 10),
(4, 12),
(5, 1), (5, 2), (5, 4), (5, 8), (5, 9), (5, 12),
(6, 1), (6, 2), (6, 3), (6, 4), (6, 5), (6, 14);

-- ------------------------------------------------------------------------------
-- 11. LEADS DEMONSTRATIVOS PARA TESTE DO CRM KANBAN (claramente marcados DEMO)
-- ------------------------------------------------------------------------------
INSERT INTO `leads` (
    `id`, `name`, `phone`, `whatsapp`, `email`, `interest_type`, `property_id`,
    `city_interest`, `neighborhood_interest`, `estimated_value`, `source`, `campaign`,
    `utm_source`, `utm_medium`, `utm_campaign`, `status_id`, `broker_id`, `notes`,
    `lgpd_consent`, `lgpd_consent_at`, `is_demo`, `last_interaction_at`, `created_at`
) VALUES
(1, '[DEMO] Ricardo Almeida', '(27) 99911-0001', '5527999110001', 'ricardo.demo@exemplo.com.br', 'vender_imovel', NULL,
 'Vitória', 'Praia do Canto', 3800000.00, 'captacao_proprietario', 'Google Ads Captação',
 'google', 'cpc', 'captacao-proprietarios-vitoria', 1, 1,
 'Registro demonstrativo de proprietário interessado em vender apartamento de 4 quartos na Praia do Canto.',
 1, NOW(), 1, NULL, DATE_SUB(NOW(), INTERVAL 6 HOUR)),

(2, '[DEMO] Mariana Costa', '(27) 99911-0002', '5527999110002', 'mariana.demo@exemplo.com.br', 'compra', 2,
 'Vila Velha', 'Interlagos', 1500000.00, 'imovel_detalhe', 'Instagram Luxo',
 'instagram', 'paid_social', 'jardins-veneza-lotes', 3, 1,
 'Registro demonstrativo — interessada no lote do Condomínio Jardins Veneza com possibilidade de permuta.',
 1, NOW(), 1, DATE_SUB(NOW(), INTERVAL 2 HOUR), DATE_SUB(NOW(), INTERVAL 2 DAY)),

(3, '[DEMO] Eduardo Nogueira', '(27) 99911-0003', '5527999110003', 'eduardo.demo@exemplo.com.br', 'avaliacao', NULL,
 'Vitória', 'Mata da Praia', 2400000.00, 'avaliacao_imovel', 'Orgânico Google',
 'google', 'organic', NULL, 4, 1,
 'Registro demonstrativo — solicitou avaliação patrimonial de residência em Mata da Praia.',
 1, NOW(), 1, DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY)),

(4, '[DEMO] Patrícia Vasconcelos', '(27) 99911-0004', '5527999110004', 'patricia.demo@exemplo.com.br', 'compra', 3,
 'Vila Velha', 'Itapuã', 699000.00, 'whatsapp', 'WhatsApp Direto',
 'whatsapp', 'direct', NULL, 6, 2,
 'Registro demonstrativo — visitou apartamento na Praia de Itapuã e enviou proposta com financiamento.',
 1, NOW(), 1, DATE_SUB(NOW(), INTERVAL 5 HOUR), DATE_SUB(NOW(), INTERVAL 7 DAY))
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `lead_interactions` (`lead_id`, `user_id`, `interaction_type`, `title`, `description`, `created_at`) VALUES
(2, 1, 'whatsapp', 'Primeiro contato via WhatsApp', 'Enviado vídeo aéreo do lote no Jardins Veneza e informações de condomínio.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 1, 'ligacao', 'Agendamento de vistoria para avaliação', 'Reunião presencial confirmada com o proprietário para levantamento técnico.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 3, 'proposta', 'Proposta apresentada', 'Cliente apresentou proposta sujeita à aprovação de crédito bancário.', DATE_SUB(NOW(), INTERVAL 5 HOUR));

INSERT INTO `lead_tasks` (`lead_id`, `assigned_user_id`, `created_by`, `title`, `description`, `due_at`, `priority`, `status`) VALUES
(1, 1, 1, 'Retornar ligação para proprietário [DEMO]', 'Apresentar metodologia de captação exclusiva Luxor e agendar visita de avaliação.', DATE_ADD(NOW(), INTERVAL 4 HOUR), 'alta', 'pendente'),
(2, 1, 1, 'Confirmar visita no Jardins Veneza [DEMO]', 'Confirmar horário de sábado com a cliente Mariana.', DATE_ADD(NOW(), INTERVAL 1 DAY), 'media', 'pendente');

SET FOREIGN_KEY_CHECKS = 1;
