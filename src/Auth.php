<?php
declare(strict_types=1);

namespace Argal;

use PDO;

final class Auth
{
    public const ROLE_PERMISSIONS = [
        'super_admin'            => ['*'],
        'administrator'          => [
            'dashboard.view', 'content.read', 'content.create', 'content.edit', 'content.submit_review',
            'content.archive', 'media.manage', 'projects.manage', 'news.manage', 'resources.manage',
            'tenders.manage', 'menus.manage', 'services.manage', 'tech.manage', 'translations.manage',
            'seo.manage', 'settings.selected', 'audit.read',
        ],
        'editor'                 => [
            'dashboard.view', 'content.read', 'content.create', 'content.edit', 'content.submit_review',
            'media.manage', 'projects.edit', 'news.edit', 'resources.edit', 'translations.manage',
        ],
        'publisher'              => [
            'dashboard.view', 'content.read', 'content.review', 'content.approve', 'content.publish',
            'content.unpublish', 'content.schedule', 'audit.read',
        ],
        'enquiry_manager'        => [
            'dashboard.view', 'enquiries.read', 'enquiries.manage', 'enquiries.export',
            'investors.read', 'investors.manage',
        ],
        'hr_manager'             => ['dashboard.view', 'jobs.manage', 'applications.manage'],
        'vendor_partner_manager' => ['dashboard.view', 'partners.manage', 'vendors.manage'],
        // Backward-compatible / future-ready aliases
        'reviewer'               => ['dashboard.view', 'content.read', 'content.review', 'content.approve', 'content.publish', 'audit.read'],
        'viewer'                 => ['dashboard.view', 'content.read', 'audit.read'],
        'investor_portal_user'   => ['portal.investor.read'],
        'vendor_portal_user'     => ['portal.vendor.read', 'portal.vendor.submit'],
    ];

    public static function currentUser(): ?array
    {
        if (empty($_SESSION['auth_user']) || !is_array($_SESSION['auth_user'])) {
            return null;
        }
        $lifetime = Env::int('SESSION_LIFETIME_MIN', 60) * 60;
        $lastActive = (int) ($_SESSION['auth_user']['last_active'] ?? $_SESSION['auth_user']['login_at'] ?? 0);
        if ($lastActive > 0 && (time() - $lastActive) > $lifetime) {
            self::logout();
            return null;
        }
        $_SESSION['auth_user']['last_active'] = time();
        return $_SESSION['auth_user'];
    }

    public static function isRateLimited(PDO $pdo, string $email, string $ip): bool
    {
        $max = Env::int('ADMIN_RATE_LIMIT_MAX', 5);
        $windowMin = Env::int('ADMIN_RATE_LIMIT_WINDOW_MIN', 15);
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM login_attempts
             WHERE (email = :email OR ip_address = :ip)
               AND succeeded = 0
               AND attempted_at >= DATE_SUB(NOW(), INTERVAL :window MINUTE)"
        );
        $stmt->bindValue(':email', strtolower(trim($email)));
        $stmt->bindValue(':ip', $ip);
        $stmt->bindValue(':window', $windowMin, PDO::PARAM_INT);
        $stmt->execute();
        return ((int) $stmt->fetchColumn()) >= $max;
    }

    public static function attemptLogin(PDO $pdo, string $email, string $password, string $ip): array
    {
        $emailNorm = strtolower(trim($email));
        if ($emailNorm === '' || $password === '') {
            return ['ok' => false, 'error' => 'Email and password are required.'];
        }

        if (self::isRateLimited($pdo, $emailNorm, $ip)) {
            return ['ok' => false, 'error' => 'Too many failed login attempts. Please wait and try again.'];
        }

        $stmt = $pdo->prepare(
            "SELECT u.*, r.slug AS role_slug, r.name AS role_name, r.permissions_json
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             WHERE u.email = :email AND u.status = 'active'
             LIMIT 1"
        );
        $stmt->execute([':email' => $emailNorm]);
        $user = $stmt->fetch();

        $ok = $user && password_verify($password, (string) $user['password_hash']);

        $log = $pdo->prepare(
            "INSERT INTO login_attempts (email, ip_address, succeeded) VALUES (:email, :ip, :ok)"
        );
        $log->execute([
            ':email' => $emailNorm,
            ':ip'    => $ip,
            ':ok'    => $ok ? 1 : 0,
        ]);

        if (!$ok) {
            return ['ok' => false, 'error' => 'Invalid email or password.'];
        }

        $upd = $pdo->prepare("UPDATE users SET last_login_at = NOW(), last_login_ip = :ip WHERE id = :id");
        $upd->execute([':ip' => $ip, ':id' => (int) $user['id']]);

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
            $perms = json_decode((string) $user['permissions_json'], true) ?: [];
            $_SESSION['auth_user'] = [
                'id'          => (int) $user['id'],
                'email'       => (string) $user['email'],
                'full_name'   => (string) $user['full_name'],
                'role'        => (string) $user['role_slug'],
                'role_name'   => (string) ($user['role_name'] ?? $user['role_slug']),
                'permissions' => $perms,
                'login_at'    => time(),
                'last_active' => time(),
            ];
            $_SESSION['is_admin'] = !in_array($user['role_slug'], ['investor_portal_user', 'vendor_portal_user'], true);
        }

        AuditLog::record($pdo, (int) $user['id'], (string) $user['email'], 'auth.login', 'users', (string) $user['id'], 'Successful login');

        return [
            'ok'   => true,
            'user' => [
                'id'        => (int) $user['id'],
                'email'     => (string) $user['email'],
                'full_name' => (string) $user['full_name'],
                'role'      => (string) $user['role_slug'],
            ],
        ];
    }

    public static function userCan(array $user, string $permission): bool
    {
        $perms = $user['permissions'] ?? [];
        if (in_array('*', $perms, true)) {
            return true;
        }
        return in_array($permission, $perms, true);
    }

    public static function canPublish(array $user): bool
    {
        return self::userCan($user, 'content.publish');
    }

    public static function requirePermission(?array $user, string $permission): bool
    {
        return $user !== null && self::userCan($user, $permission);
    }

    public static function logout(?PDO $pdo = null): void
    {
        if ($pdo && !empty($_SESSION['auth_user'])) {
            AuditLog::record(
                $pdo,
                (int) $_SESSION['auth_user']['id'],
                (string) $_SESSION['auth_user']['email'],
                'auth.logout',
                'users',
                (string) $_SESSION['auth_user']['id'],
                'User signed out'
            );
        }
        unset($_SESSION['auth_user'], $_SESSION['is_admin']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}
