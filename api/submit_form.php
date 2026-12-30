<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/data.php';

use Argal\Database;
use Argal\Env;
use Argal\Validator;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$redirect = (string) ($_POST['redirect'] ?? '../contact');
// Prevent open redirects
if (str_contains($redirect, '://') || str_starts_with($redirect, '//')) {
    $redirect = '../contact';
}

function fail_redirect(string $msg, string $redirect): never
{
    $_SESSION['flash_msg'] = $msg;
    $_SESSION['flash_type'] = 'error';
    header('Location: ' . $redirect);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    fail_redirect('Security token mismatch. Please refresh the page and try again.', $redirect);
}

// Honeypot bot trap
if (trim((string) ($_POST['website_url'] ?? '')) !== '') {
    fail_redirect('Submission rejected by anti-spam protection.', $redirect);
}

// Math spam challenge
$expected = (int) ($_SESSION['spam_a'] ?? 0) + (int) ($_SESSION['spam_b'] ?? 0);
if ((int) ($_POST['spam'] ?? -1) !== $expected) {
    fail_redirect('Spam verification failed. Please enter the correct sum and retry.', $redirect);
}

// Simple session rate limit (max 5 submissions / 10 min)
$now = time();
$history = array_filter($_SESSION['form_submit_times'] ?? [], fn($t) => ($now - (int) $t) < 600);
if (count($history) >= 5) {
    fail_redirect('Rate limit reached. Please wait a few minutes before submitting again.', $redirect);
}

// Map human labels or canonical keys to the 8 canonical form_type values
$rawType = trim((string) ($_POST['type'] ?? 'general_corporate'));
$typeAliases = [
    'Government and PSU Enquiry'     => 'government_psu',
    'Government & PSU Enquiry'       => 'government_psu',
    'Project and EPC Enquiry'        => 'project_epc',
    'Project Enquiry'                => 'project_epc',
    'EPC Partnership'                => 'project_epc',
    'Investor Enquiry'               => 'investor_funding',
    'Investors and Funding Partners' => 'investor_funding',
    'International Business Enquiry' => 'international_business',
    'Vendor Registration'            => 'vendor_contractor',
    'Supplier Registration'          => 'vendor_contractor',
    'Vendors and Contractors'        => 'vendor_contractor',
    'Business Associate Registration'=> 'vendor_contractor',
    'Technology Partner Enquiry'     => 'technology_partner',
    'Career Application'             => 'careers_recruitment',
    'Careers and Recruitment'        => 'careers_recruitment',
    'Corporate Enquiry'              => 'general_corporate',
    'Client Enquiry'                 => 'general_corporate',
];
$formType = $typeAliases[$rawType] ?? strtolower(str_replace(' ', '_', $rawType));
if (!in_array($formType, Validator::ENQUIRY_FORM_TYPES, true)) {
    $formType = 'general_corporate';
}

$fullName = trim((string) ($_POST['fullName'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$org = trim((string) ($_POST['organization'] ?? ''));
$subject = trim((string) ($_POST['subject'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$consent = !empty($_POST['consent']);

$v = Validator::validateEnquiry([
    'form_type' => $formType,
    'full_name' => $fullName,
    'email'     => $email,
    'phone'     => $phone,
    'message'   => $message,
    'consent'   => $consent ? '1' : '',
], true);

if (!$v['ok']) {
    fail_redirect(implode(' ', array_values($v['errors'])), $redirect);
}

$ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$ref = 'ARG-' . strtoupper(bin2hex(random_bytes(4)));

try {
    $pdo = Database::connection();

    // Secure private upload handling (stored OUTSIDE public web root path in storage/private_uploads/)
    $attachmentMediaId = null;
    if (!empty($_FILES['attachment']['name']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
        $maxBytes = Env::int('MAX_UPLOAD_BYTES', 5242880);
        $uCheck = Validator::validateUpload($_FILES['attachment'], ['pdf', 'doc', 'docx'], $maxBytes);
        if (!$uCheck['ok']) {
            fail_redirect($uCheck['error'], $redirect);
        }
        $safeName = 'doc_' . bin2hex(random_bytes(10)) . '.' . $uCheck['ext'];
        $privDir = dirname(__DIR__) . '/storage/private_uploads';
        if (!is_dir($privDir)) {
            mkdir($privDir, 0770, true);
        }
        $dest = $privDir . '/' . $safeName;
        if (!is_uploaded_file($_FILES['attachment']['tmp_name']) || !move_uploaded_file($_FILES['attachment']['tmp_name'], $dest)) {
            fail_redirect('Failed to store uploaded document securely. Please retry.', $redirect);
        }
        $mime = function_exists('mime_content_type') ? (mime_content_type($dest) ?: 'application/octet-stream') : 'application/octet-stream';
        $mIns = $pdo->prepare(
            "INSERT INTO media_assets (slug, filename, original_name, storage_path, mime_type, file_size_bytes, visibility, status, verification_status)
             VALUES (:s, :fn, :orig, :path, :mime, :sz, 'private', 'published', 'unverified')"
        );
        $mIns->execute([
            ':s'    => 'priv-' . bin2hex(random_bytes(6)),
            ':fn'   => $safeName,
            ':orig' => basename((string) $_FILES['attachment']['name']),
            ':path' => 'storage/private_uploads/' . $safeName,
            ':mime' => $mime,
            ':sz'   => (int) filesize($dest),
        ]);
        $attachmentMediaId = (int) $pdo->lastInsertId();
    }

    // Persist enquiry to MySQL
    $ins = $pdo->prepare(
        "INSERT INTO enquiries (reference_code, form_type, full_name, email, phone, organization, subject, message, consent_accepted, attachment_media_id, source_page, locale, ip_address, workflow_status)
         VALUES (:ref, :ft, :fn, :em, :ph, :org, :sub, :msg, 1, :att, :src, :loc, :ip, 'new')"
    );
    $ins->execute([
        ':ref' => $ref,
        ':ft'  => $formType,
        ':fn'  => $fullName,
        ':em'  => $email,
        ':ph'  => $phone,
        ':org' => $org,
        ':sub' => $subject !== '' ? $subject : null,
        ':msg' => $message,
        ':att' => $attachmentMediaId,
        ':src' => $redirect,
        ':loc' => $CURRENT_LANG ?? 'en',
        ':ip'  => $ip,
    ]);

    // If career application, mirror into job_applications for HR workflow isolation
    if ($formType === 'careers_recruitment') {
        $appIns = $pdo->prepare(
            "INSERT INTO job_applications (reference_code, full_name, email, phone, current_organization, target_role, cover_note, resume_media_id, application_status)
             VALUES (:ref, :fn, :em, :ph, :org, :role, :note, :res, 'received')"
        );
        $appIns->execute([
            ':ref'  => $ref,
            ':fn'   => $fullName,
            ':em'   => $email,
            ':ph'   => $phone,
            ':org'  => $org,
            ':role' => $subject !== '' ? $subject : 'General Application',
            ':note' => $message,
            ':res'  => $attachmentMediaId,
        ]);
    }
} catch (Throwable $e) {
    fail_redirect('Unable to save submission right now. Please try again later.', $redirect);
}

// Record rate-limit timestamp & rotate spam challenge
$history[] = $now;
$_SESSION['form_submit_times'] = array_values($history);
$_SESSION['spam_a'] = random_int(2, 8);
$_SESSION['spam_b'] = random_int(2, 8);

// Honest notification status (never claim SMTP sent unless configured & succeeded)
$smtpHost = Env::get('SMTP_HOST', '');
$mailStatus = 'Stored securely in the CMS Inbox (SMTP email notifications pending provider configuration in .env).';
if ($smtpHost !== '') {
    $routeSt = $pdo->prepare("SELECT recipient_emails FROM form_routing_rules WHERE form_type = :ft AND is_active = 1 LIMIT 1");
    $routeSt->execute([':ft' => $formType]);
    $destEmail = (string) ($routeSt->fetchColumn() ?: CONTACT_EMAIL);
    $sent = @mail($destEmail, "[Argal] {$formType} ({$ref})", "From: {$fullName} <{$email}>\nPhone: {$phone}\nOrg: {$org}\n\n{$message}");
    if ($sent) {
        $mailStatus = "Stored securely in CMS Inbox and notification dispatched to {$destEmail}.";
    } else {
        $mailStatus = 'Stored securely in CMS Inbox (outbound mail relay returned an error; please check SMTP settings).';
    }
}

$_SESSION['flash_msg'] = "Thank you — submission recorded with Reference ID {$ref}. {$mailStatus}";
$_SESSION['flash_type'] = 'success';
header('Location: ' . $redirect);
exit;
