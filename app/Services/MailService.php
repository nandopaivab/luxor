<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\SettingModel;

class MailService
{
    public static function notifyNewLead(array $lead): bool
    {
        $settings = SettingModel::allAssoc();
        $to = (string) (app_config('mail.admin_notify') ?: ($settings['company_email'] ?? 'contato@imoveisluxor.com.br'));
        $from = (string) app_config('mail.from_address', 'noreply@imoveisluxor.com.br');
        $fromName = (string) app_config('mail.from_name', 'LUXOR Negócios Imobiliários');

        $sourceLabel = lead_source_label((string) ($lead['source'] ?? 'site_contato'));
        $interestLabel = lead_interest_label((string) ($lead['interest_type'] ?? 'informacoes'));
        $subject = "[LUXOR CRM] Novo Lead: {$lead['name']} — {$interestLabel}";

        $lines = [
            'LUXOR — NEGÓCIOS IMOBILIÁRIOS | NOTIFICAÇÃO DE NOVO LEAD',
            '============================================================',
            'Nome: ' . ($lead['name'] ?? '—'),
            'Telefone: ' . ($lead['phone'] ?? '—'),
            'WhatsApp: ' . ($lead['whatsapp'] ?? '—'),
            'E-mail: ' . ($lead['email'] ?? '—'),
            'Interesse: ' . $interestLabel,
            'Origem: ' . $sourceLabel,
            'Cidade/Bairro: ' . trim(($lead['city_interest'] ?? '') . ' ' . ($lead['neighborhood_interest'] ?? '')),
            'Valor estimado: ' . (!empty($lead['estimated_value']) ? format_money($lead['estimated_value']) : 'Não informado'),
            'UTM Source/Campaign: ' . trim(($lead['utm_source'] ?? '') . ' / ' . ($lead['utm_campaign'] ?? '')),
            '------------------------------------------------------------',
            'Observações:',
            (string) ($lead['notes'] ?? 'Sem observações adicionais.'),
            '------------------------------------------------------------',
            'Acesse o CRM para atender este lead:',
            base_url('/admin/crm/leads/' . ($lead['id'] ?? '')),
        ];

        $body = implode("\n", $lines);

        // Sempre registra no log de notificações para auditoria no Plesk
        self::writeLog($to, $subject, $body);

        if (!app_config('mail.enabled', false)) {
            return true;
        }

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . mb_encode_mimeheader($fromName, 'UTF-8') . " <{$from}>",
            'Reply-To: ' . (!empty($lead['email']) ? $lead['email'] : $from),
            'X-Mailer: LUXOR-CRM/1.0',
        ];

        return @mail($to, mb_encode_mimeheader($subject, 'UTF-8'), $body, implode("\r\n", $headers));
    }

    private static function writeLog(string $to, string $subject, string $body): void
    {
        try {
            $logFile = LUXOR_ROOT . '/storage/logs/mail.log';
            $entry = sprintf(
                "[%s] TO: %s | SUBJECT: %s\n%s\n\n",
                date('Y-m-d H:i:s'),
                $to,
                $subject,
                $body
            );
            @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
        } catch (\Throwable) {
            // ignora erro de disco
        }
    }
}
