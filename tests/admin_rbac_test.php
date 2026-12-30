<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Auth;
use Argal\Database;
use Argal\Validator;

$passed = 0;
$failed = 0;

function tcheck(string $label, bool $cond, string $detail = ''): void
{
    global $passed, $failed;
    if ($cond) {
        echo "[PASS] {$label}\n";
        $passed++;
    } else {
        echo "[FAIL] {$label}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
        $failed++;
    }
}

$pdo = Database::connection();

// 1. Verify all 7 requested Admin RBAC roles exist in DB
$requiredRoles = ['super_admin','administrator','editor','publisher','enquiry_manager','hr_manager','vendor_partner_manager'];
$dbRoles = $pdo->query("SELECT slug FROM roles")->fetchAll(PDO::FETCH_COLUMN);
$missingRoles = array_diff($requiredRoles, $dbRoles);
tcheck('All 7 requested Admin RBAC roles present in DB', empty($missingRoles), implode(', ', $missingRoles));

// 2. Verify server-side RBAC permission boundaries
$roleMap = [];
foreach ($pdo->query("SELECT slug, permissions_json FROM roles")->fetchAll() as $r) {
    $roleMap[$r['slug']] = ['permissions' => json_decode((string)$r['permissions_json'], true) ?: []];
}

tcheck('Super Admin has full control (*)', Auth::userCan($roleMap['super_admin'], 'users.manage'));
tcheck('Administrator can manage media & projects', Auth::userCan($roleMap['administrator'], 'media.manage') && Auth::userCan($roleMap['administrator'], 'projects.manage'));
tcheck('Administrator CANNOT manage users/roles', !Auth::userCan($roleMap['administrator'], '*'));
tcheck('Editor can edit pages & submit review', Auth::userCan($roleMap['editor'], 'content.edit') && Auth::userCan($roleMap['editor'], 'content.submit_review'));
tcheck('Editor CANNOT publish content', !Auth::canPublish($roleMap['editor']));
tcheck('Publisher CAN approve & publish content', Auth::userCan($roleMap['publisher'], 'content.approve') && Auth::canPublish($roleMap['publisher']));
tcheck('Publisher CANNOT manage users or settings', !Auth::userCan($roleMap['publisher'], 'settings.selected') && !Auth::userCan($roleMap['publisher'], '*'));
tcheck('Enquiry Manager CAN manage & export enquiries', Auth::userCan($roleMap['enquiry_manager'], 'enquiries.manage') && Auth::userCan($roleMap['enquiry_manager'], 'enquiries.export'));
tcheck('Enquiry Manager CANNOT access pages or jobs', !Auth::userCan($roleMap['enquiry_manager'], 'content.edit') && !Auth::userCan($roleMap['enquiry_manager'], 'jobs.manage'));
tcheck('HR Manager CAN manage jobs & applications', Auth::userCan($roleMap['hr_manager'], 'jobs.manage') && Auth::userCan($roleMap['hr_manager'], 'applications.manage'));
tcheck('HR Manager CANNOT access enquiries or vendors', !Auth::userCan($roleMap['hr_manager'], 'enquiries.read') && !Auth::userCan($roleMap['hr_manager'], 'vendors.manage'));
tcheck('Vendor/Partner Manager CAN manage partners & vendors', Auth::userCan($roleMap['vendor_partner_manager'], 'partners.manage') && Auth::userCan($roleMap['vendor_partner_manager'], 'vendors.manage'));
tcheck('Vendor/Partner Manager CANNOT access applications or publish', !Auth::userCan($roleMap['vendor_partner_manager'], 'applications.manage') && !Auth::canPublish($roleMap['vendor_partner_manager']));

// 3. Workflow transition enforcement
tcheck('Editor blocked from publishing approved -> published', !Validator::canTransitionStatus('approved', 'published', $roleMap['editor'])['ok']);
tcheck('Publisher allowed to publish approved -> published', Validator::canTransitionStatus('approved', 'published', $roleMap['publisher'])['ok']);

echo "\nRBAC SUMMARY: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
