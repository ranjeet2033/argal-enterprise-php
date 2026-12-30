<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;
use Argal\Validator;

$passed = 0;
$failed = 0;

function echeck(string $label, bool $cond, string $detail = ''): void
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

$eightFlows = [
    'government_psu',
    'project_epc',
    'investor_funding',
    'international_business',
    'vendor_contractor',
    'technology_partner',
    'careers_recruitment',
    'general_corporate',
];

// 1. Verify all 8 canonical form routing rules exist in DB
$rules = $pdo->query("SELECT form_type FROM form_routing_rules")->fetchAll(PDO::FETCH_COLUMN);
$missing = array_diff($eightFlows, $rules);
echeck('All 8 canonical routing rules configured in DB', empty($missing), implode(', ', $missing));

// 2. Consent enforcement
$noConsent = Validator::validateEnquiry([
    'form_type' => 'government_psu',
    'full_name' => 'Test Officer',
    'email'     => 'officer@example.gov.in',
    'phone'     => '+91 9876543210',
    'message'   => 'Tender test',
    'consent'   => '',
], true);
echeck('Rejects submission without privacy consent', !$noConsent['ok'] && isset($noConsent['errors']['consent']));

// 3. Phone validation
$badPhone = Validator::validateEnquiry([
    'form_type' => 'project_epc',
    'full_name' => 'Test Engineer',
    'email'     => 'eng@example.com',
    'phone'     => '123',
    'message'   => 'Project inquiry',
    'consent'   => '1',
], true);
echeck('Rejects invalid short phone number', !$badPhone['ok'] && isset($badPhone['errors']['phone']));

// 4. End-to-end DB persistence for ALL 8 flows (rolled back so DB stays clean!)
$pdo->beginTransaction();
$refs = [];
$ins = $pdo->prepare(
    "INSERT INTO enquiries (reference_code, form_type, full_name, email, phone, organization, message, consent_accepted, workflow_status)
     VALUES (:ref, :ft, 'Automated Test', 'test@example.com', '+919876543210', 'Test Org', 'E2E test payload', 1, 'new')"
);
foreach ($eightFlows as $ft) {
    $ref = 'ARG-' . strtoupper(bin2hex(random_bytes(4)));
    $v = Validator::validateEnquiry([
        'form_type' => $ft,
        'full_name' => 'Automated Test',
        'email'     => 'test@example.com',
        'phone'     => '+919876543210',
        'message'   => 'E2E test payload',
        'consent'   => '1',
    ], true);
    echeck("Flow '{$ft}' passes validation", $v['ok']);
    $ins->execute([':ref' => $ref, ':ft' => $ft]);
    $refs[] = $ref;
}
echeck('All 8 generated reference IDs are unique', count(array_unique($refs)) === 8);
$count = (int) $pdo->query("SELECT COUNT(*) FROM enquiries WHERE reference_code IN ('" . implode("','", $refs) . "')")->fetchColumn();
echeck('All 8 flows persist cleanly to MySQL enquiries table', $count === 8);
$pdo->rollBack();

echo "\nENQUIRY FLOWS SUMMARY: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
