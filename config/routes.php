<?php
declare(strict_types=1);

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\CrmController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\PageAdminController;
use App\Controllers\Admin\PropertyAdminController;
use App\Controllers\Admin\ReportController;
use App\Controllers\Admin\SettingsAdminController;
use App\Controllers\Admin\UserAdminController;
use App\Controllers\InstallController;
use App\Controllers\LeadCaptureController;
use App\Controllers\PropertyController;
use App\Controllers\SeoController;
use App\Controllers\SiteController;
use App\Core\Router;

/** @var Router $router */

// ==============================================================================
// ASSISTENTE DE INSTALAÇÃO PLESK (disponível apenas antes de configurar .env)
// ==============================================================================
$router->get('/instalar', [InstallController::class, 'index']);
$router->post('/instalar', [InstallController::class, 'run']);

// ==============================================================================
// SEO TÉCNICO & IA
// ==============================================================================
$router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
$router->get('/robots.txt', [SeoController::class, 'robots']);
$router->get('/llms.txt', [SeoController::class, 'llms']);

// ==============================================================================
// SITE INSTITUCIONAL & PORTAL DE IMÓVEIS
// ==============================================================================
$router->get('/', [SiteController::class, 'home']);
$router->get('/sobre', [SiteController::class, 'about']);
$router->get('/comprar', [PropertyController::class, 'buy']);
$router->get('/alugar', [PropertyController::class, 'rent']);
$router->get('/destaques', [PropertyController::class, 'featured']);
$router->get('/imoveis', [PropertyController::class, 'catalog']);
$router->get('/imoveis/{slug}', [PropertyController::class, 'show']);

$router->get('/vender-meu-imovel', [SiteController::class, 'sellProperty']);
$router->get('/avaliacao-de-imoveis', [SiteController::class, 'appraisal']);
$router->get('/contato', [SiteController::class, 'contact']);

$router->get('/politica-de-privacidade', [SiteController::class, 'legal']);
$router->get('/politica-de-cookies', [SiteController::class, 'legal']);
$router->get('/termos-de-uso', [SiteController::class, 'legal']);

// Formulários públicos integrados ao CRM
$router->post('/contato', [LeadCaptureController::class, 'submitContact']);
$router->post('/vender-meu-imovel', [LeadCaptureController::class, 'submitSellProperty']);
$router->post('/avaliacao-de-imoveis', [LeadCaptureController::class, 'submitAppraisal']);
$router->post('/imoveis/{slug}/interesse', [LeadCaptureController::class, 'submitPropertyInterest']);

// Endpoints AJAX públicos
$router->get('/api/neighborhoods', [PropertyController::class, 'neighborhoodsApi']);
$router->post('/api/whatsapp-lead', [LeadCaptureController::class, 'whatsappLeadApi']);

// ==============================================================================
// PAINEL ADMINISTRATIVO & AUTENTICAÇÃO
// ==============================================================================
$router->get('/admin/login', [AuthController::class, 'loginForm']);
$router->post('/admin/login', [AuthController::class, 'login']);
$router->post('/admin/logout', [AuthController::class, 'logout']);
$router->get('/admin/minha-senha', [AuthController::class, 'changePasswordForm']);
$router->post('/admin/minha-senha', [AuthController::class, 'changePassword']);

// Dashboard
$router->get('/admin', [DashboardController::class, 'index']);

// Imóveis (Admin)
$router->get('/admin/imoveis', [PropertyAdminController::class, 'index']);
$router->get('/admin/imoveis/novo', [PropertyAdminController::class, 'create']);
$router->post('/admin/imoveis', [PropertyAdminController::class, 'store']);
$router->get('/admin/imoveis/{id}/editar', [PropertyAdminController::class, 'edit']);
$router->post('/admin/imoveis/{id}/atualizar', [PropertyAdminController::class, 'update']);
$router->post('/admin/imoveis/{id}/publicar', [PropertyAdminController::class, 'togglePublish']);
$router->post('/admin/imoveis/{id}/excluir', [PropertyAdminController::class, 'destroy']);
$router->post('/admin/imoveis/{id}/fotos/{imageId}/principal', [PropertyAdminController::class, 'setPrimaryImage']);
$router->post('/admin/imoveis/{id}/fotos/{imageId}/excluir', [PropertyAdminController::class, 'deleteImage']);
$router->post('/admin/catalogo', [PropertyAdminController::class, 'storeCatalogItem']);

// CRM & Leads
$router->get('/admin/crm', [CrmController::class, 'kanban']);
$router->get('/admin/crm/lista', [CrmController::class, 'list']);
$router->get('/admin/crm/leads/novo', [CrmController::class, 'create']);
$router->post('/admin/crm/leads', [CrmController::class, 'store']);
$router->get('/admin/crm/leads/{id}', [CrmController::class, 'show']);
$router->post('/admin/crm/leads/{id}/atualizar', [CrmController::class, 'update']);
$router->post('/admin/crm/leads/{id}/stage', [CrmController::class, 'moveStageApi']);
$router->post('/admin/crm/leads/{id}/interacoes', [CrmController::class, 'addInteraction']);
$router->post('/admin/crm/leads/{id}/tarefas', [CrmController::class, 'addTask']);
$router->post('/admin/crm/leads/{id}/visitas', [CrmController::class, 'addVisit']);
$router->post('/admin/crm/leads/{id}/propostas', [CrmController::class, 'addProposal']);
$router->post('/admin/crm/leads/{id}/excluir', [CrmController::class, 'destroy']);
$router->post('/admin/crm/tarefas/{taskId}/toggle', [CrmController::class, 'toggleTask']);

// Relatórios & Exportação CSV / Excel
$router->get('/admin/relatorios', [ReportController::class, 'index']);
$router->get('/admin/relatorios/exportar-leads', [ReportController::class, 'exportLeads']);
$router->get('/admin/relatorios/exportar-imoveis', [ReportController::class, 'exportProperties']);

// Páginas, SEO & Redirecionamentos 301
$router->get('/admin/paginas', [PageAdminController::class, 'index']);
$router->get('/admin/paginas/nova', [PageAdminController::class, 'create']);
$router->post('/admin/paginas', [PageAdminController::class, 'store']);
$router->get('/admin/paginas/{id}/editar', [PageAdminController::class, 'edit']);
$router->post('/admin/paginas/{id}/atualizar', [PageAdminController::class, 'update']);
$router->post('/admin/paginas/{id}/excluir', [PageAdminController::class, 'destroy']);
$router->post('/admin/seo/redirecionamentos', [PageAdminController::class, 'storeRedirect']);
$router->post('/admin/seo/redirecionamentos/{id}/excluir', [PageAdminController::class, 'deleteRedirect']);

// Usuários, Corretores & Logs
$router->get('/admin/usuarios', [UserAdminController::class, 'index']);
$router->get('/admin/usuarios/novo', [UserAdminController::class, 'create']);
$router->post('/admin/usuarios', [UserAdminController::class, 'store']);
$router->get('/admin/usuarios/{id}/editar', [UserAdminController::class, 'edit']);
$router->post('/admin/usuarios/{id}/atualizar', [UserAdminController::class, 'update']);
$router->get('/admin/logs', [UserAdminController::class, 'logs']);

// Configurações, Integrações & Backups
$router->get('/admin/configuracoes', [SettingsAdminController::class, 'index']);
$router->post('/admin/configuracoes', [SettingsAdminController::class, 'update']);
$router->post('/admin/configuracoes/backup', [SettingsAdminController::class, 'createBackup']);
$router->get('/admin/configuracoes/backup/{file}', [SettingsAdminController::class, 'downloadBackup']);

// ==============================================================================
// PÁGINAS LOCAIS DE SEO (catch-all amigável — ex.: /imoveis-de-luxo-em-vitoria-es)
// ==============================================================================
$router->get('/{slug}', [SiteController::class, 'localSeoPage']);
