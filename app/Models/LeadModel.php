<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Services\MailService;
use PDO;

class LeadModel
{
    public static function statuses(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM lead_status ORDER BY sort_order ASC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findStatus(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM lead_status WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function create(array $data, ?int $createdByUserId = null, bool $notify = true): int
    {
        $pdo = Database::connection();
        $utm = get_utm();

        // Status padrão: Novo lead (id=1)
        $statusId = !empty($data['status_id']) ? (int) $data['status_id'] : 1;

        // Se o imóvel estiver vinculado e nenhum corretor foi especificado, atribui ao corretor do imóvel
        $brokerId = !empty($data['broker_id']) ? (int) $data['broker_id'] : null;
        if ($brokerId === null && !empty($data['property_id'])) {
            $pStmt = $pdo->prepare('SELECT broker_id FROM properties WHERE id = :id LIMIT 1');
            $pStmt->execute(['id' => (int) $data['property_id']]);
            $pBroker = $pStmt->fetchColumn();
            if ($pBroker) {
                $brokerId = (int) $pBroker;
            }
        }

        $phone = trim((string) ($data['phone'] ?? ''));
        $whatsapp = trim((string) ($data['whatsapp'] ?? '')) ?: $phone;

        $utmSource = trim((string) ($data['utm_source'] ?? $utm['utm_source'] ?? '')) ?: null;
        $utmMedium = trim((string) ($data['utm_medium'] ?? $utm['utm_medium'] ?? '')) ?: null;
        $utmCampaign = trim((string) ($data['utm_campaign'] ?? $utm['utm_campaign'] ?? '')) ?: null;
        $utmContent = trim((string) ($data['utm_content'] ?? $utm['utm_content'] ?? '')) ?: null;
        $utmTerm = trim((string) ($data['utm_term'] ?? $utm['utm_term'] ?? '')) ?: null;
        $campaign = trim((string) ($data['campaign'] ?? '')) ?: $utmCampaign;

        $lgpdConsent = !empty($data['lgpd_consent']) ? 1 : 0;

        $stmt = $pdo->prepare(
            'INSERT INTO leads (
                name, phone, whatsapp, email, interest_type, property_id,
                city_interest, neighborhood_interest, estimated_value,
                property_type_interest, bedrooms_interest, area_interest,
                source, campaign, utm_source, utm_medium, utm_campaign, utm_content, utm_term,
                referrer_url, landing_page, status_id, broker_id, notes,
                lgpd_consent, lgpd_consent_at, ip_address, is_demo
            ) VALUES (
                :name, :phone, :whatsapp, :email, :interest_type, :property_id,
                :city_interest, :neighborhood_interest, :estimated_value,
                :property_type_interest, :bedrooms_interest, :area_interest,
                :source, :campaign, :utm_source, :utm_medium, :utm_campaign, :utm_content, :utm_term,
                :referrer_url, :landing_page, :status_id, :broker_id, :notes,
                :lgpd_consent, :lgpd_consent_at, :ip_address, :is_demo
            )'
        );

        $stmt->execute([
            'name' => trim((string) $data['name']),
            'phone' => $phone ?: null,
            'whatsapp' => $whatsapp ?: null,
            'email' => trim((string) ($data['email'] ?? '')) ?: null,
            'interest_type' => trim((string) ($data['interest_type'] ?? 'informacoes')),
            'property_id' => !empty($data['property_id']) ? (int) $data['property_id'] : null,
            'city_interest' => trim((string) ($data['city_interest'] ?? '')) ?: null,
            'neighborhood_interest' => trim((string) ($data['neighborhood_interest'] ?? '')) ?: null,
            'estimated_value' => parse_decimal($data['estimated_value'] ?? null),
            'property_type_interest' => trim((string) ($data['property_type_interest'] ?? '')) ?: null,
            'bedrooms_interest' => isset($data['bedrooms_interest']) && $data['bedrooms_interest'] !== '' ? (int) $data['bedrooms_interest'] : null,
            'area_interest' => parse_decimal($data['area_interest'] ?? null),
            'source' => trim((string) ($data['source'] ?? 'site_contato')),
            'campaign' => $campaign ?: null,
            'utm_source' => $utmSource,
            'utm_medium' => $utmMedium,
            'utm_campaign' => $utmCampaign,
            'utm_content' => $utmContent,
            'utm_term' => $utmTerm,
            'referrer_url' => $utm['referrer_url'] ?? null,
            'landing_page' => $utm['landing_page'] ?? ($_SERVER['REQUEST_URI'] ?? null),
            'status_id' => $statusId,
            'broker_id' => $brokerId,
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
            'lgpd_consent' => $lgpdConsent,
            'lgpd_consent_at' => $lgpdConsent ? date('Y-m-d H:i:s') : null,
            'ip_address' => client_ip(),
            'is_demo' => !empty($data['is_demo']) ? 1 : 0,
        ]);

        $leadId = (int) $pdo->lastInsertId();

        // Registra interação inicial do sistema
        $sourceLabel = lead_source_label((string) ($data['source'] ?? 'site_contato'));
        self::addInteraction(
            $leadId,
            $createdByUserId,
            'sistema',
            'Lead registrado via ' . $sourceLabel,
            trim((string) ($data['notes'] ?? '')) ?: 'Contato captado automaticamente pelo portal Luxor.',
            null,
            $statusId,
            false
        );

        // Registra também em contact_messages quando originado de formulário público
        if (empty($data['skip_contact_message'])) {
            $cmStmt = $pdo->prepare(
                'INSERT INTO contact_messages (lead_id, form_type, name, email, phone, subject, message, payload_json, lgpd_consent, ip_address)
                 VALUES (:lead_id, :form_type, :name, :email, :phone, :subject, :message, :payload_json, :lgpd_consent, :ip_address)'
            );
            $cmStmt->execute([
                'lead_id' => $leadId,
                'form_type' => trim((string) ($data['source'] ?? 'site_contato')),
                'name' => trim((string) $data['name']),
                'email' => trim((string) ($data['email'] ?? '')) ?: null,
                'phone' => $phone ?: null,
                'subject' => lead_interest_label((string) ($data['interest_type'] ?? 'informacoes')),
                'message' => trim((string) ($data['notes'] ?? '')) ?: null,
                'payload_json' => json_encode([
                    'city' => $data['city_interest'] ?? null,
                    'neighborhood' => $data['neighborhood_interest'] ?? null,
                    'estimated_value' => $data['estimated_value'] ?? null,
                    'property_id' => $data['property_id'] ?? null,
                    'utm_source' => $utmSource,
                    'utm_campaign' => $utmCampaign,
                ], JSON_UNESCAPED_UNICODE),
                'lgpd_consent' => $lgpdConsent,
                'ip_address' => client_ip(),
            ]);
        }

        if ($notify) {
            $leadRecord = self::find($leadId);
            if ($leadRecord) {
                MailService::notifyNewLead($leadRecord);
            }
        }

        return $leadId;
    }

    public static function filter(array $filters = [], ?int $scopedBrokerId = null): array
    {
        $pdo = Database::connection();
        $where = ['1=1'];
        $params = [];

        if ($scopedBrokerId !== null) {
            $where[] = '(l.broker_id = :scoped_broker OR l.broker_id IS NULL)';
            $params['scoped_broker'] = $scopedBrokerId;
        } elseif (!empty($filters['broker_id'])) {
            if ($filters['broker_id'] === 'unassigned') {
                $where[] = 'l.broker_id IS NULL';
            } else {
                $where[] = 'l.broker_id = :broker_id';
                $params['broker_id'] = (int) $filters['broker_id'];
            }
        }

        if (!empty($filters['q'])) {
            $like = '%' . trim((string) $filters['q']) . '%';
            $where[] = '(l.name LIKE :q1 OR l.phone LIKE :q2 OR l.whatsapp LIKE :q3 OR l.email LIKE :q4 OR l.city_interest LIKE :q5 OR l.neighborhood_interest LIKE :q6)';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
            $params['q5'] = $like;
            $params['q6'] = $like;
        }

        if (!empty($filters['status_id'])) {
            $where[] = 'l.status_id = :status_id';
            $params['status_id'] = (int) $filters['status_id'];
        }

        if (!empty($filters['source'])) {
            $where[] = 'l.source = :source';
            $params['source'] = (string) $filters['source'];
        }

        if (!empty($filters['interest_type'])) {
            $where[] = 'l.interest_type = :interest_type';
            $params['interest_type'] = (string) $filters['interest_type'];
        }

        if (!empty($filters['date_from'])) {
            $where[] = 'l.created_at >= :date_from';
            $params['date_from'] = $filters['date_from'] . ' 00:00:00';
        }

        if (!empty($filters['date_to'])) {
            $where[] = 'l.created_at <= :date_to';
            $params['date_to'] = $filters['date_to'] . ' 23:59:59';
        }

        if (!empty($filters['unattended'])) {
            $hours = max(1, (int) SettingModel::get('lead_unattended_hours', '4'));
            $cutoff = date('Y-m-d H:i:s', time() - ($hours * 3600));
            $where[] = 'l.last_interaction_at IS NULL AND ls.is_final = 0 AND l.created_at <= :unattended_cutoff';
            $params['unattended_cutoff'] = $cutoff;
        }

        $sql = 'SELECT l.*,
                       ls.name AS status_name, ls.slug AS status_slug, ls.color AS status_color, ls.is_final, ls.is_converted,
                       p.internal_code AS property_code, p.title AS property_title, p.slug AS property_slug,
                       u.name AS broker_name,
                       (SELECT COUNT(*) FROM lead_tasks lt WHERE lt.lead_id = l.id AND lt.status = \'pendente\') AS pending_tasks_count,
                       (SELECT COUNT(*) FROM lead_attachments la WHERE la.lead_id = l.id) AS attachments_count
                FROM leads l
                INNER JOIN lead_status ls ON ls.id = l.status_id
                LEFT JOIN properties p ON p.id = l.property_id
                LEFT JOIN brokers b ON b.id = l.broker_id
                LEFT JOIN users u ON u.id = b.user_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY l.created_at DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $leads = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $hours = max(1, (int) SettingModel::get('lead_unattended_hours', '4'));
        $cutoffTs = time() - ($hours * 3600);
        foreach ($leads as &$lead) {
            $lead['is_unattended'] = empty($lead['last_interaction_at'])
                && empty($lead['is_final'])
                && (strtotime((string) $lead['created_at']) <= $cutoffTs);
        }
        unset($lead);

        return $leads;
    }

    public static function kanbanBoard(array $filters = [], ?int $scopedBrokerId = null): array
    {
        $statuses = self::statuses();
        $leads = self::filter($filters, $scopedBrokerId);

        $columns = [];
        foreach ($statuses as $st) {
            $columns[(int) $st['id']] = [
                'status' => $st,
                'leads' => [],
            ];
        }
        foreach ($leads as $lead) {
            $sid = (int) $lead['status_id'];
            if (isset($columns[$sid])) {
                $columns[$sid]['leads'][] = $lead;
            }
        }
        return array_values($columns);
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT l.*,
                    ls.name AS status_name, ls.slug AS status_slug, ls.color AS status_color, ls.is_final, ls.is_converted,
                    p.internal_code AS property_code, p.title AS property_title, p.slug AS property_slug,
                    u.name AS broker_name, b.creci AS broker_creci
             FROM leads l
             INNER JOIN lead_status ls ON ls.id = l.status_id
             LEFT JOIN properties p ON p.id = l.property_id
             LEFT JOIN brokers b ON b.id = l.broker_id
             LEFT JOIN users u ON u.id = b.user_id
             WHERE l.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $lead = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$lead) {
            return null;
        }
        $lead['interactions'] = self::interactions($id);
        $lead['tasks'] = self::tasks($id);
        $lead['visits'] = self::visits($id);
        $lead['proposals'] = self::proposals($id);
        $lead['attachments'] = self::attachments($id);
        return $lead;
    }

    public static function update(int $id, array $data, int $userId): void
    {
        $existing = self::find($id);
        if (!$existing) {
            return;
        }

        $pdo = Database::connection();
        $newStatusId = !empty($data['status_id']) ? (int) $data['status_id'] : (int) $existing['status_id'];
        $statusRow = self::findStatus($newStatusId);
        $convertedAt = $existing['converted_at'];
        if ($statusRow && !empty($statusRow['is_converted']) && !$convertedAt) {
            $convertedAt = date('Y-m-d H:i:s');
        }

        $stmt = $pdo->prepare(
            'UPDATE leads SET
                name = :name,
                phone = :phone,
                whatsapp = :whatsapp,
                email = :email,
                interest_type = :interest_type,
                property_id = :property_id,
                city_interest = :city_interest,
                neighborhood_interest = :neighborhood_interest,
                estimated_value = :estimated_value,
                source = :source,
                campaign = :campaign,
                status_id = :status_id,
                broker_id = :broker_id,
                notes = :notes,
                converted_at = :converted_at
             WHERE id = :id'
        );

        $stmt->execute([
            'name' => trim((string) $data['name']),
            'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            'whatsapp' => trim((string) ($data['whatsapp'] ?? '')) ?: null,
            'email' => trim((string) ($data['email'] ?? '')) ?: null,
            'interest_type' => trim((string) ($data['interest_type'] ?? $existing['interest_type'])),
            'property_id' => !empty($data['property_id']) ? (int) $data['property_id'] : null,
            'city_interest' => trim((string) ($data['city_interest'] ?? '')) ?: null,
            'neighborhood_interest' => trim((string) ($data['neighborhood_interest'] ?? '')) ?: null,
            'estimated_value' => parse_decimal($data['estimated_value'] ?? null),
            'source' => trim((string) ($data['source'] ?? $existing['source'])),
            'campaign' => trim((string) ($data['campaign'] ?? '')) ?: null,
            'status_id' => $newStatusId,
            'broker_id' => array_key_exists('broker_id', $data)
                ? (!empty($data['broker_id']) ? (int) $data['broker_id'] : null)
                : $existing['broker_id'],
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
            'converted_at' => $convertedAt,
            'id' => $id,
        ]);

        if ((int) $existing['status_id'] !== $newStatusId) {
            $newLabel = $statusRow['name'] ?? ('Etapa #' . $newStatusId);
            self::addInteraction(
                $id,
                $userId,
                'status',
                'Etapa alterada para: ' . $newLabel,
                "Movimentação de '{$existing['status_name']}' para '{$newLabel}'.",
                (int) $existing['status_id'],
                $newStatusId,
                true
            );
        }
    }

    public static function moveStage(int $leadId, int $newStatusId, int $userId): bool
    {
        $existing = self::find($leadId);
        $statusRow = self::findStatus($newStatusId);
        if (!$existing || !$statusRow) {
            return false;
        }

        $pdo = Database::connection();
        $convertedAt = (!empty($statusRow['is_converted']) && empty($existing['converted_at']))
            ? date('Y-m-d H:i:s')
            : $existing['converted_at'];

        $stmt = $pdo->prepare(
            'UPDATE leads SET status_id = :sid, converted_at = :conv, last_interaction_at = :now WHERE id = :id'
        );
        $stmt->execute([
            'sid' => $newStatusId,
            'conv' => $convertedAt,
            'now' => date('Y-m-d H:i:s'),
            'id' => $leadId,
        ]);

        if ((int) $existing['status_id'] !== $newStatusId) {
            self::addInteraction(
                $leadId,
                $userId,
                'status',
                'Etapa movida no Kanban: ' . $statusRow['name'],
                "Lead movido de '{$existing['status_name']}' para '{$statusRow['name']}'.",
                (int) $existing['status_id'],
                $newStatusId,
                true
            );
        }

        return true;
    }

    public static function addInteraction(
        int $leadId,
        ?int $userId,
        string $type,
        string $title,
        string $description,
        ?int $oldStatusId = null,
        ?int $newStatusId = null,
        bool $markAttended = true
    ): int {
        $pdo = Database::connection();
        $now = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare(
            'INSERT INTO lead_interactions (lead_id, user_id, interaction_type, title, description, old_status_id, new_status_id, created_at)
             VALUES (:lead_id, :user_id, :type, :title, :description, :old_sid, :new_sid, :now)'
        );
        $stmt->execute([
            'lead_id' => $leadId,
            'user_id' => $userId,
            'type' => substr($type, 0, 40),
            'title' => substr($title, 0, 180),
            'description' => $description,
            'old_sid' => $oldStatusId,
            'new_sid' => $newStatusId,
            'now' => $now,
        ]);

        if ($markAttended) {
            $pdo->prepare('UPDATE leads SET last_interaction_at = :now WHERE id = :id')
                ->execute(['now' => $now, 'id' => $leadId]);
        }

        return (int) $pdo->lastInsertId();
    }

    public static function interactions(int $leadId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT li.*, u.name AS user_name
             FROM lead_interactions li
             LEFT JOIN users u ON u.id = li.user_id
             WHERE li.lead_id = :id
             ORDER BY li.created_at DESC, li.id DESC'
        );
        $stmt->execute(['id' => $leadId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addTask(int $leadId, array $data, int $createdBy): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO lead_tasks (lead_id, assigned_user_id, created_by, title, description, due_at, priority, status)
             VALUES (:lead_id, :assigned, :creator, :title, :desc, :due_at, :priority, \'pendente\')'
        );
        $stmt->execute([
            'lead_id' => $leadId,
            'assigned' => !empty($data['assigned_user_id']) ? (int) $data['assigned_user_id'] : $createdBy,
            'creator' => $createdBy,
            'title' => trim((string) $data['title']),
            'desc' => trim((string) ($data['description'] ?? '')) ?: null,
            'due_at' => str_replace('T', ' ', trim((string) $data['due_at'])),
            'priority' => in_array($data['priority'] ?? 'media', ['baixa', 'media', 'alta'], true) ? $data['priority'] : 'media',
        ]);
        self::addInteraction($leadId, $createdBy, 'tarefa', 'Tarefa criada: ' . $data['title'], 'Prazo: ' . $data['due_at']);
        return (int) $pdo->lastInsertId();
    }

    public static function toggleTask(int $taskId, int $userId): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM lead_tasks WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $taskId]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$task) {
            return;
        }
        $isDone = $task['status'] === 'concluida';
        $newStatus = $isDone ? 'pendente' : 'concluida';
        $upd = $pdo->prepare('UPDATE lead_tasks SET status = :st, completed_at = :comp WHERE id = :id');
        $upd->execute([
            'st' => $newStatus,
            'comp' => $isDone ? null : date('Y-m-d H:i:s'),
            'id' => $taskId,
        ]);
        if (!$isDone) {
            self::addInteraction((int) $task['lead_id'], $userId, 'tarefa', 'Tarefa concluída', (string) $task['title']);
        }
    }

    public static function tasks(int $leadId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT lt.*, u.name AS assigned_name
             FROM lead_tasks lt
             LEFT JOIN users u ON u.id = lt.assigned_user_id
             WHERE lt.lead_id = :id
             ORDER BY (lt.status = \'pendente\') DESC, lt.due_at ASC'
        );
        $stmt->execute(['id' => $leadId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addVisit(int $leadId, array $data, int $userId): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO property_visits (lead_id, property_id, broker_id, scheduled_at, status, notes, created_by)
             VALUES (:lead_id, :property_id, :broker_id, :scheduled_at, \'agendada\', :notes, :creator)'
        );
        $stmt->execute([
            'lead_id' => $leadId,
            'property_id' => !empty($data['property_id']) ? (int) $data['property_id'] : null,
            'broker_id' => !empty($data['broker_id']) ? (int) $data['broker_id'] : null,
            'scheduled_at' => str_replace('T', ' ', trim((string) $data['scheduled_at'])),
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
            'creator' => $userId,
        ]);
        self::addInteraction($leadId, $userId, 'visita', 'Visita agendada', 'Data: ' . $data['scheduled_at'] . ' — ' . ($data['notes'] ?? ''));
        return (int) $pdo->lastInsertId();
    }

    public static function visits(int $leadId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT pv.*, p.internal_code, p.title AS property_title, u.name AS broker_name
             FROM property_visits pv
             LEFT JOIN properties p ON p.id = pv.property_id
             LEFT JOIN brokers b ON b.id = pv.broker_id
             LEFT JOIN users u ON u.id = b.user_id
             WHERE pv.lead_id = :id
             ORDER BY pv.scheduled_at DESC'
        );
        $stmt->execute(['id' => $leadId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addProposal(int $leadId, array $data, int $userId): int
    {
        $pdo = Database::connection();
        $val = parse_decimal($data['proposed_value'] ?? null) ?? 0.0;
        $stmt = $pdo->prepare(
            'INSERT INTO property_proposals (lead_id, property_id, broker_id, proposed_value, payment_conditions, status, notes, proposed_at, created_by)
             VALUES (:lead_id, :property_id, :broker_id, :val, :cond, \'enviada\', :notes, :proposed_at, :creator)'
        );
        $stmt->execute([
            'lead_id' => $leadId,
            'property_id' => !empty($data['property_id']) ? (int) $data['property_id'] : null,
            'broker_id' => !empty($data['broker_id']) ? (int) $data['broker_id'] : null,
            'val' => $val,
            'cond' => trim((string) ($data['payment_conditions'] ?? '')) ?: null,
            'notes' => trim((string) ($data['notes'] ?? '')) ?: null,
            'proposed_at' => !empty($data['proposed_at']) ? $data['proposed_at'] : date('Y-m-d'),
            'creator' => $userId,
        ]);
        self::addInteraction($leadId, $userId, 'proposta', 'Proposta registrada: ' . format_money($val), (string) ($data['payment_conditions'] ?? ''));
        return (int) $pdo->lastInsertId();
    }

    public static function proposals(int $leadId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT pp.*, p.internal_code, p.title AS property_title, u.name AS broker_name
             FROM property_proposals pp
             LEFT JOIN properties p ON p.id = pp.property_id
             LEFT JOIN brokers b ON b.id = pp.broker_id
             LEFT JOIN users u ON u.id = b.user_id
             WHERE pp.lead_id = :id
             ORDER BY pp.proposed_at DESC, pp.id DESC'
        );
        $stmt->execute(['id' => $leadId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addAttachment(int $leadId, array $uploaded): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO lead_attachments (lead_id, file_path, original_name, mime_type, file_size)
             VALUES (:lead_id, :file_path, :original_name, :mime_type, :file_size)'
        );
        $stmt->execute([
            'lead_id' => $leadId,
            'file_path' => $uploaded['webp_path'] ?: $uploaded['file_path'],
            'original_name' => $uploaded['original_name'],
            'mime_type' => $uploaded['mime_type'],
            'file_size' => (int) ($uploaded['file_size'] ?? 0),
        ]);
    }

    public static function attachments(int $leadId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM lead_attachments WHERE lead_id = :id ORDER BY id ASC');
        $stmt->execute(['id' => $leadId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('DELETE FROM leads WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function dashboardMetrics(?string $dateFrom = null, ?string $dateTo = null, ?int $scopedBrokerId = null): array
    {
        $pdo = Database::connection();
        $where = ['1=1'];
        $params = [];

        if ($scopedBrokerId !== null) {
            $where[] = '(l.broker_id = :scoped_broker OR l.broker_id IS NULL)';
            $params['scoped_broker'] = $scopedBrokerId;
        }
        if ($dateFrom) {
            $where[] = 'l.created_at >= :date_from';
            $params['date_from'] = $dateFrom . ' 00:00:00';
        }
        if ($dateTo) {
            $where[] = 'l.created_at <= :date_to';
            $params['date_to'] = $dateTo . ' 23:59:59';
        }

        $whereSql = implode(' AND ', $where);
        $hours = max(1, (int) SettingModel::get('lead_unattended_hours', '4'));
        $cutoff = date('Y-m-d H:i:s', time() - ($hours * 3600));

        $kpiStmt = $pdo->prepare(
            "SELECT
                COUNT(*) AS total_leads,
                SUM(CASE WHEN ls.slug = 'novo-lead' THEN 1 ELSE 0 END) AS new_leads,
                SUM(CASE WHEN ls.slug IN ('primeiro-contato','em-atendimento') THEN 1 ELSE 0 END) AS in_progress,
                SUM(CASE WHEN ls.slug = 'visita-agendada' THEN 1 ELSE 0 END) AS visits_scheduled,
                SUM(CASE WHEN ls.slug IN ('proposta-apresentada','em-negociacao') THEN 1 ELSE 0 END) AS in_negotiation,
                SUM(CASE WHEN ls.is_converted = 1 THEN 1 ELSE 0 END) AS converted,
                SUM(CASE WHEN ls.is_lost = 1 THEN 1 ELSE 0 END) AS lost,
                SUM(CASE WHEN l.last_interaction_at IS NULL AND ls.is_final = 0 AND l.created_at <= :cutoff THEN 1 ELSE 0 END) AS unattended
             FROM leads l
             INNER JOIN lead_status ls ON ls.id = l.status_id
             WHERE {$whereSql}"
        );
        $kpiStmt->execute(array_merge($params, ['cutoff' => $cutoff]));
        $kpi = array_map(static fn($v) => (int) ($v ?? 0), $kpiStmt->fetch(PDO::FETCH_ASSOC) ?: []);
        $kpi['conversion_rate'] = $kpi['total_leads'] > 0
            ? round(($kpi['converted'] / $kpi['total_leads']) * 100, 1)
            : 0.0;

        // Origem dos contatos
        $srcStmt = $pdo->prepare(
            "SELECT l.source, COUNT(*) AS total
             FROM leads l
             INNER JOIN lead_status ls ON ls.id = l.status_id
             WHERE {$whereSql}
             GROUP BY l.source
             ORDER BY total DESC"
        );
        $srcStmt->execute($params);
        $bySource = $srcStmt->fetchAll(PDO::FETCH_ASSOC);

        // Leads por etapa
        $stStmt = $pdo->prepare(
            "SELECT ls.name, ls.color, COUNT(l.id) AS total
             FROM lead_status ls
             LEFT JOIN leads l ON l.status_id = ls.id AND " . str_replace('l.', 'l.', $whereSql) . "
             GROUP BY ls.id, ls.name, ls.color, ls.sort_order
             ORDER BY ls.sort_order ASC"
        );
        $stStmt->execute($params);
        $byStage = $stStmt->fetchAll(PDO::FETCH_ASSOC);

        // Desempenho por corretor
        $brokerStmt = $pdo->prepare(
            "SELECT u.name AS broker_name, b.creci,
                    COUNT(l.id) AS total_leads,
                    SUM(CASE WHEN ls.is_converted = 1 THEN 1 ELSE 0 END) AS converted,
                    SUM(CASE WHEN ls.slug = 'visita-agendada' THEN 1 ELSE 0 END) AS visits,
                    SUM(CASE WHEN ls.slug IN ('proposta-apresentada','em-negociacao') THEN 1 ELSE 0 END) AS negotiating
             FROM brokers b
             INNER JOIN users u ON u.id = b.user_id
             LEFT JOIN leads l ON l.broker_id = b.id" . ($dateFrom ? ' AND l.created_at >= :df' : '') . ($dateTo ? ' AND l.created_at <= :dt' : '') . "
             LEFT JOIN lead_status ls ON ls.id = l.status_id
             WHERE b.is_active = 1
             GROUP BY b.id, u.name, b.creci
             ORDER BY total_leads DESC"
        );
        $bParams = [];
        if ($dateFrom) {
            $bParams['df'] = $dateFrom . ' 00:00:00';
        }
        if ($dateTo) {
            $bParams['dt'] = $dateTo . ' 23:59:59';
        }
        $brokerStmt->execute($bParams);
        $byBroker = $brokerStmt->fetchAll(PDO::FETCH_ASSOC);

        // Evolução diária (últimos registros no período)
        $tlStmt = $pdo->prepare(
            "SELECT DATE(l.created_at) AS day_date, COUNT(*) AS total
             FROM leads l
             INNER JOIN lead_status ls ON ls.id = l.status_id
             WHERE {$whereSql}
             GROUP BY DATE(l.created_at)
             ORDER BY day_date ASC"
        );
        $tlStmt->execute($params);
        $timeline = $tlStmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'kpi' => $kpi,
            'by_source' => $bySource,
            'by_stage' => $byStage,
            'by_broker' => $byBroker,
            'timeline' => $timeline,
        ];
    }

    public static function upcomingTasks(?int $userId = null, int $limit = 8): array
    {
        $pdo = Database::connection();
        $where = ["lt.status = 'pendente'"];
        $params = [];
        if ($userId !== null) {
            $where[] = 'lt.assigned_user_id = :uid';
            $params['uid'] = $userId;
        }
        $stmt = $pdo->prepare(
            'SELECT lt.*, l.name AS lead_name, u.name AS assigned_name
             FROM lead_tasks lt
             INNER JOIN leads l ON l.id = lt.lead_id
             LEFT JOIN users u ON u.id = lt.assigned_user_id
             WHERE ' . implode(' AND ', $where) . '
             ORDER BY lt.due_at ASC
             LIMIT :limit'
        );
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
