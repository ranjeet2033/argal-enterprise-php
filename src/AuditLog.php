<?php
declare(strict_types=1);

namespace Argal;

use PDO;

final class AuditLog
{
    public static function record(
        PDO $pdo,
        ?int $userId,
        ?string $userEmail,
        string $action,
        string $entityType,
        ?string $entityId = null,
        ?string $summary = null,
        ?array $diff = null
    ): void {
        $stmt = $pdo->prepare(
            "INSERT INTO audit_logs (user_id, user_email, action, entity_type, entity_id, summary, diff_json, ip_address, user_agent)
             VALUES (:uid, :email, :action, :etype, :eid, :summary, :diff, :ip, :ua)"
        );
        $safeSummary = $summary !== null
            ? (function_exists('mb_substr') ? mb_substr($summary, 0, 500) : substr($summary, 0, 500))
            : null;
        $rawUa = (string) ($_SERVER['HTTP_USER_AGENT'] ?? 'cli');
        $safeUa = function_exists('mb_substr') ? mb_substr($rawUa, 0, 255) : substr($rawUa, 0, 255);

        $stmt->execute([
            ':uid'     => $userId,
            ':email'   => $userEmail,
            ':action'  => $action,
            ':etype'   => $entityType,
            ':eid'     => $entityId,
            ':summary' => $safeSummary,
            ':diff'    => $diff !== null ? json_encode($diff, JSON_UNESCAPED_UNICODE) : null,
            ':ip'      => $_SERVER['REMOTE_ADDR'] ?? 'cli',
            ':ua'      => $safeUa,
        ]);
    }

    public static function saveRevision(
        PDO $pdo,
        string $entityType,
        int $entityId,
        string $statusSnapshot,
        array $payload,
        ?int $userId = null,
        ?string $note = null
    ): int {
        $maxStmt = $pdo->prepare(
            "SELECT COALESCE(MAX(version_no), 0) FROM content_revisions WHERE entity_type = :t AND entity_id = :id"
        );
        $maxStmt->execute([':t' => $entityType, ':id' => $entityId]);
        $nextVersion = ((int) $maxStmt->fetchColumn()) + 1;

        $ins = $pdo->prepare(
            "INSERT INTO content_revisions (entity_type, entity_id, version_no, status_snapshot, payload_json, change_note, created_by)
             VALUES (:t, :id, :ver, :st, :payload, :note, :uid)"
        );
        $ins->execute([
            ':t'       => $entityType,
            ':id'      => $entityId,
            ':ver'     => $nextVersion,
            ':st'      => $statusSnapshot,
            ':payload' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            ':note'    => $note,
            ':uid'     => $userId,
        ]);

        return $nextVersion;
    }
}
