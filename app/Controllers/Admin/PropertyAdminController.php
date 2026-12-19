<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\CatalogModel;
use App\Models\PropertyModel;
use App\Models\SettingModel;
use App\Models\UserModel;
use App\Services\ActivityLogger;
use App\Services\UploadService;

class PropertyAdminController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requirePermission('properties.view');

        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
            'purpose' => trim((string) ($_GET['purpose'] ?? '')),
            'city_id' => (int) ($_GET['city_id'] ?? 0),
            'is_published' => $_GET['is_published'] ?? '',
            'sort' => 'recent',
        ];
        if (Auth::isBroker() && Auth::brokerId()) {
            $filters['broker_id'] = Auth::brokerId();
        }

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = PropertyModel::search($filters, $page, 15, false);

        $this->renderAdmin('admin/properties/index', [
            'pageTitle' => 'Gerenciamento de Imóveis',
            'filters' => $filters,
            'result' => $result,
            'cities' => CatalogModel::cities(false),
        ]);
    }

    public function create(array $params = []): void
    {
        $this->requirePermission('properties.create');
        $this->renderAdmin('admin/properties/form', [
            'pageTitle' => 'Cadastrar Novo Imóvel',
            'property' => null,
            'cities' => CatalogModel::cities(false),
            'neighborhoods' => CatalogModel::neighborhoods(null, false),
            'propertyTypes' => CatalogModel::propertyTypes(false),
            'features' => CatalogModel::propertyFeatures(false),
            'brokers' => UserModel::brokers(false),
            'googleMapsApiKey' => SettingModel::get('google_maps_api_key', ''),
        ]);
    }

    public function store(array $params = []): void
    {
        $this->requirePermission('properties.create');
        $this->verifyCsrfOrFail();

        $title = trim((string) ($_POST['title'] ?? ''));
        $cityId = (int) ($_POST['city_id'] ?? 0);
        $typeId = (int) ($_POST['property_type_id'] ?? 0);

        if ($title === '' || $cityId <= 0 || $typeId <= 0) {
            Session::setOld($_POST);
            Session::flash('error', 'Preencha os campos obrigatórios: título, tipo de imóvel e cidade.');
            $this->redirect('/admin/imoveis/novo');
        }

        $data = $_POST;
        if (!Auth::can('properties.publish')) {
            $data['is_published'] = 0;
        }
        if (Auth::isBroker() && Auth::brokerId()) {
            $data['broker_id'] = Auth::brokerId();
        }

        try {
            $propertyId = PropertyModel::create($data, (int) Auth::id());
            $uploaded = $this->handlePropertyImages($propertyId, $title);

            ActivityLogger::log('property.create', 'property', $propertyId, "Imóvel cadastrado: {$title}", ['photos' => $uploaded]);
            Session::flash('success', "Imóvel cadastrado com sucesso! ({$uploaded} foto(s) enviada(s)).");
            $this->redirect('/admin/imoveis/' . $propertyId . '/editar');
        } catch (\Throwable $e) {
            Session::setOld($_POST);
            Session::flash('error', 'Erro ao cadastrar imóvel: ' . $e->getMessage());
            $this->redirect('/admin/imoveis/novo');
        }
    }

    public function edit(array $params = []): void
    {
        $this->requirePermission('properties.edit');
        $id = (int) ($params['id'] ?? 0);
        $property = PropertyModel::find($id);
        if (!$property) {
            $this->abort404();
        }
        if (Auth::isBroker() && Auth::brokerId() && (int) $property['broker_id'] !== Auth::brokerId()) {
            $this->abort403('Você só pode editar imóveis atribuídos à sua carteira.');
        }

        $this->renderAdmin('admin/properties/form', [
            'pageTitle' => 'Editar Imóvel: ' . $property['internal_code'],
            'property' => $property,
            'cities' => CatalogModel::cities(false),
            'neighborhoods' => CatalogModel::neighborhoods(null, false),
            'propertyTypes' => CatalogModel::propertyTypes(false),
            'features' => CatalogModel::propertyFeatures(false),
            'brokers' => UserModel::brokers(false),
            'googleMapsApiKey' => SettingModel::get('google_maps_api_key', ''),
        ]);
    }

    public function update(array $params = []): void
    {
        $this->requirePermission('properties.edit');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        $property = PropertyModel::find($id);
        if (!$property) {
            $this->abort404();
        }
        if (Auth::isBroker() && Auth::brokerId() && (int) $property['broker_id'] !== Auth::brokerId()) {
            $this->abort403();
        }

        $data = $_POST;
        if (!Auth::can('properties.publish')) {
            $data['is_published'] = $property['is_published'];
        }

        try {
            PropertyModel::update($id, $data);
            $uploaded = $this->handlePropertyImages($id, (string) ($data['title'] ?? $property['title']));

            ActivityLogger::log('property.update', 'property', $id, "Imóvel atualizado: {$data['title']}");
            Session::flash('success', 'Imóvel atualizado com sucesso!' . ($uploaded > 0 ? " ({$uploaded} nova(s) foto(s))." : ''));
        } catch (\Throwable $e) {
            Session::flash('error', 'Erro ao atualizar imóvel: ' . $e->getMessage());
        }
        $this->redirect('/admin/imoveis/' . $id . '/editar');
    }

    public function togglePublish(array $params = []): void
    {
        $this->requirePermission('properties.publish');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        $state = PropertyModel::togglePublish($id);
        if ($state !== null) {
            ActivityLogger::log('property.publish', 'property', $id, $state ? 'Imóvel publicado.' : 'Imóvel despublicado.');
            Session::flash('success', $state ? 'Imóvel publicado no site.' : 'Imóvel despublicado.');
        }
        $this->redirect('/admin/imoveis');
    }

    public function destroy(array $params = []): void
    {
        $this->requirePermission('properties.delete');
        $this->verifyCsrfOrFail();
        $id = (int) ($params['id'] ?? 0);
        PropertyModel::softDelete($id);
        ActivityLogger::log('property.delete', 'property', $id, 'Imóvel excluído do catálogo.');
        Session::flash('success', 'Imóvel removido com sucesso.');
        $this->redirect('/admin/imoveis');
    }

    public function setPrimaryImage(array $params = []): void
    {
        $this->requirePermission('properties.edit');
        $this->verifyCsrfOrFail();
        $propertyId = (int) ($params['id'] ?? 0);
        $imageId = (int) ($params['imageId'] ?? 0);
        PropertyModel::setPrimaryImage($propertyId, $imageId);
        Session::flash('success', 'Foto principal atualizada.');
        $this->redirect('/admin/imoveis/' . $propertyId . '/editar#galeria');
    }

    public function deleteImage(array $params = []): void
    {
        $this->requirePermission('properties.edit');
        $this->verifyCsrfOrFail();
        $propertyId = (int) ($params['id'] ?? 0);
        $imageId = (int) ($params['imageId'] ?? 0);
        PropertyModel::deleteImage($propertyId, $imageId);
        Session::flash('success', 'Fotografia removida da galeria.');
        $this->redirect('/admin/imoveis/' . $propertyId . '/editar#galeria');
    }

    public function storeCatalogItem(array $params = []): void
    {
        $this->requirePermission('properties.create');
        $this->verifyCsrfOrFail();

        $kind = (string) ($_POST['kind'] ?? '');
        try {
            if ($kind === 'city' && !empty($_POST['name'])) {
                CatalogModel::createCity((string) $_POST['name'], (string) ($_POST['state'] ?? 'Espírito Santo'), (string) ($_POST['uf'] ?? 'ES'));
                Session::flash('success', 'Cidade cadastrada com sucesso.');
            } elseif ($kind === 'neighborhood' && !empty($_POST['name']) && !empty($_POST['city_id'])) {
                CatalogModel::createNeighborhood((int) $_POST['city_id'], (string) $_POST['name']);
                Session::flash('success', 'Bairro cadastrado com sucesso.');
            } elseif ($kind === 'feature' && !empty($_POST['name'])) {
                CatalogModel::createFeature((string) $_POST['name']);
                Session::flash('success', 'Característica cadastrada com sucesso.');
            }
        } catch (\Throwable $e) {
            Session::flash('error', 'Não foi possível cadastrar o item (pode já existir).');
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/admin/imoveis');
    }

    private function handlePropertyImages(int $propertyId, string $altPrefix): int
    {
        if (empty($_FILES['images'])) {
            return 0;
        }
        $files = UploadService::normalizeMultipleFiles($_FILES['images']);
        $count = 0;
        foreach ($files as $idx => $file) {
            try {
                $uploaded = UploadService::uploadImage($file, 'imoveis/' . $propertyId, true);
                PropertyModel::addImage($propertyId, $uploaded, $altPrefix . ' — Foto ' . ($idx + 1), false);
                $count++;
            } catch (\Throwable $e) {
                Session::flash('warning', 'Uma imagem não pôde ser enviada: ' . $e->getMessage());
            }
        }
        return $count;
    }
}
