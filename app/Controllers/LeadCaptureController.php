<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\LeadModel;
use App\Models\PropertyModel;
use App\Services\UploadService;

class LeadCaptureController extends Controller
{
    public function submitContact(array $params = []): void
    {
        $this->verifyCsrfOrFail();
        $this->checkHoneypot('/contato');

        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $interest = trim((string) ($_POST['interest_type'] ?? 'informacoes'));
        $message = trim((string) ($_POST['message'] ?? ''));
        $lgpd = !empty($_POST['lgpd_consent']);

        if ($name === '' || ($phone === '' && $email === '') || !$lgpd) {
            Session::setOld($_POST);
            Session::flash('error', 'Preencha seu nome, telefone ou e-mail e concorde com a Política de Privacidade (LGPD).');
            $this->redirect('/contato');
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::setOld($_POST);
            Session::flash('error', 'Informe um endereço de e-mail válido.');
            $this->redirect('/contato');
        }

        LeadModel::create([
            'name' => $name,
            'phone' => $phone,
            'whatsapp' => trim((string) ($_POST['whatsapp'] ?? $phone)),
            'email' => $email,
            'interest_type' => $interest,
            'source' => 'site_contato',
            'notes' => $message,
            'lgpd_consent' => 1,
        ]);

        Session::flash('success', 'Mensagem enviada com sucesso! Um especialista da Luxor entrará em contato em breve.');
        $this->redirect('/contato');
    }

    public function submitPropertyInterest(array $params = []): void
    {
        $this->verifyCsrfOrFail();
        $slug = (string) ($params['slug'] ?? '');
        $property = PropertyModel::findBySlug($slug, true);
        if (!$property) {
            $this->abort404();
        }
        $redirectTo = '/imoveis/' . $property['slug'] . '#formulario-interesse';
        $this->checkHoneypot($redirectTo);

        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        $lgpd = !empty($_POST['lgpd_consent']);

        if ($name === '' || ($phone === '' && $email === '') || !$lgpd) {
            Session::setOld($_POST);
            Session::flash('error', 'Informe seu nome, telefone/WhatsApp e aceite o consentimento LGPD para receber atendimento.');
            $this->redirect($redirectTo);
        }

        LeadModel::create([
            'name' => $name,
            'phone' => $phone,
            'whatsapp' => $phone,
            'email' => $email,
            'interest_type' => $property['purpose'] === 'locacao' ? 'locacao' : 'compra',
            'property_id' => (int) $property['id'],
            'city_interest' => $property['city_name'] ?? null,
            'neighborhood_interest' => $property['neighborhood_name'] ?? null,
            'estimated_value' => $property['price'] ?? $property['rent_price'] ?? null,
            'source' => 'imovel_detalhe',
            'notes' => "Interesse no imóvel {$property['internal_code']} — {$property['title']}.\n" . $message,
            'broker_id' => !empty($property['broker_id']) ? (int) $property['broker_id'] : null,
            'lgpd_consent' => 1,
        ]);

        Session::flash('success', 'Recebemos seu interesse neste imóvel! Nossa equipe retornará rapidamente.');
        $this->redirect($redirectTo);
    }

    public function submitSellProperty(array $params = []): void
    {
        $this->verifyCsrfOrFail();
        $this->checkHoneypot('/vender-meu-imovel');

        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $propertyType = trim((string) ($_POST['property_type'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $neighborhood = trim((string) ($_POST['neighborhood'] ?? ''));
        $estimatedValue = trim((string) ($_POST['estimated_value'] ?? ''));
        $bedrooms = trim((string) ($_POST['bedrooms'] ?? ''));
        $area = trim((string) ($_POST['area'] ?? ''));
        $details = trim((string) ($_POST['details'] ?? ''));
        $lgpd = !empty($_POST['lgpd_consent']);

        if ($name === '' || $phone === '' || $city === '' || !$lgpd) {
            Session::setOld($_POST);
            Session::flash('error', 'Preencha nome, telefone/WhatsApp, cidade do imóvel e aceite o consentimento LGPD.');
            $this->redirect('/vender-meu-imovel#cadastro-proprietario');
        }

        $notesParts = [
            'CAPTAÇÃO DE PROPRIETÁRIO — QUER VENDER SEU IMÓVEL',
            'Tipo de imóvel: ' . ($propertyType ?: 'Não informado'),
            'Localização: ' . trim($city . ($neighborhood ? ' — ' . $neighborhood : '')),
            'Quartos: ' . ($bedrooms !== '' ? $bedrooms : 'Não informado'),
            'Área aproximada: ' . ($area !== '' ? $area . ' m²' : 'Não informada'),
            'Valor pretendido: ' . ($estimatedValue !== '' ? $estimatedValue : 'A avaliar'),
        ];
        if ($details !== '') {
            $notesParts[] = 'Informações adicionais: ' . $details;
        }

        $leadId = LeadModel::create([
            'name' => $name,
            'phone' => $phone,
            'whatsapp' => $phone,
            'email' => $email,
            'interest_type' => 'vender_imovel',
            'city_interest' => $city,
            'neighborhood_interest' => $neighborhood,
            'estimated_value' => $estimatedValue,
            'property_type_interest' => $propertyType,
            'bedrooms_interest' => $bedrooms !== '' ? (int) $bedrooms : null,
            'area_interest' => $area,
            'source' => 'captacao_proprietario',
            'notes' => implode("\n", $notesParts),
            'lgpd_consent' => 1,
        ]);

        // Processa upload seguro de fotos enviadas pelo proprietário (máximo 6 fotos)
        $uploadedCount = 0;
        if (!empty($_FILES['photos'])) {
            $files = array_slice(UploadService::normalizeMultipleFiles($_FILES['photos']), 0, 6);
            foreach ($files as $file) {
                try {
                    $saved = UploadService::uploadImage($file, 'leads/' . $leadId, true);
                    LeadModel::addAttachment($leadId, $saved);
                    $uploadedCount++;
                } catch (\Throwable $e) {
                    error_log('[LUXOR OWNER PHOTO UPLOAD] ' . $e->getMessage());
                }
            }
        }

        $extraMsg = $uploadedCount > 0 ? " ({$uploadedCount} foto(s) recebida(s) com segurança)" : '';
        Session::flash('success', "Cadastro recebido com sucesso{$extraMsg}! Nossa diretoria comercial entrará em contato para apresentar sua estratégia de venda personalizada.");
        $this->redirect('/vender-meu-imovel#cadastro-proprietario');
    }

    public function submitAppraisal(array $params = []): void
    {
        $this->verifyCsrfOrFail();
        $this->checkHoneypot('/avaliacao-de-imoveis');

        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $propertyType = trim((string) ($_POST['property_type'] ?? ''));
        $city = trim((string) ($_POST['city'] ?? ''));
        $neighborhood = trim((string) ($_POST['neighborhood'] ?? ''));
        $area = trim((string) ($_POST['area'] ?? ''));
        $bedrooms = trim((string) ($_POST['bedrooms'] ?? ''));
        $estimatedValue = trim((string) ($_POST['estimated_value'] ?? ''));
        $details = trim((string) ($_POST['details'] ?? ''));
        $lgpd = !empty($_POST['lgpd_consent']);

        if ($name === '' || $phone === '' || $city === '' || !$lgpd) {
            Session::setOld($_POST);
            Session::flash('error', 'Preencha seu nome, telefone/WhatsApp, cidade e concorde com a Política de Privacidade.');
            $this->redirect('/avaliacao-de-imoveis#form-avaliacao');
        }

        $notes = implode("\n", array_filter([
            'SOLICITAÇÃO DE AVALIAÇÃO PATRIMONIAL',
            'Tipo: ' . ($propertyType ?: 'Não informado'),
            'Cidade/Bairro: ' . trim($city . ($neighborhood ? ' — ' . $neighborhood : '')),
            $area !== '' ? 'Área aproximada: ' . $area . ' m²' : null,
            $bedrooms !== '' ? 'Quartos: ' . $bedrooms : null,
            $estimatedValue !== '' ? 'Expectativa de valor: ' . $estimatedValue : null,
            $details !== '' ? 'Detalhes: ' . $details : null,
        ]));

        LeadModel::create([
            'name' => $name,
            'phone' => $phone,
            'whatsapp' => $phone,
            'email' => $email,
            'interest_type' => 'avaliacao',
            'city_interest' => $city,
            'neighborhood_interest' => $neighborhood,
            'estimated_value' => $estimatedValue,
            'property_type_interest' => $propertyType,
            'bedrooms_interest' => $bedrooms !== '' ? (int) $bedrooms : null,
            'area_interest' => $area,
            'source' => 'avaliacao_imovel',
            'notes' => $notes,
            'lgpd_consent' => 1,
        ]);

        Session::flash('success', 'Solicitação de avaliação registrada! Nossa equipe entrará em contato para agendar o levantamento técnico.');
        $this->redirect('/avaliacao-de-imoveis#form-avaliacao');
    }

    public function whatsappLeadApi(array $params = []): void
    {
        $this->verifyCsrfOrFail(true);

        $raw = file_get_contents('php://input');
        $payload = json_decode((string) $raw, true);
        if (!is_array($payload)) {
            $payload = $_POST;
        }

        $name = trim((string) ($payload['name'] ?? ''));
        $phone = trim((string) ($payload['phone'] ?? ''));
        $message = trim((string) ($payload['message'] ?? ''));
        $propertyId = !empty($payload['property_id']) ? (int) $payload['property_id'] : null;

        if ($name === '' || $phone === '') {
            $this->json(['ok' => false, 'message' => 'Informe seu nome e WhatsApp para iniciar o atendimento.'], 422);
            return;
        }

        $leadId = LeadModel::create([
            'name' => $name,
            'phone' => $phone,
            'whatsapp' => $phone,
            'interest_type' => $propertyId ? 'compra' : 'informacoes',
            'property_id' => $propertyId,
            'source' => 'whatsapp',
            'notes' => $message ?: 'Atendimento iniciado via botão de WhatsApp no site.',
            'lgpd_consent' => 1,
        ]);

        $this->json(['ok' => true, 'lead_id' => $leadId]);
    }

    private function checkHoneypot(string $redirectTo): void
    {
        if (!empty($_POST['website_hp'])) {
            Session::flash('success', 'Solicitação recebida com sucesso.');
            $this->redirect($redirectTo);
        }
    }
}
