<?php
declare(strict_types=1);

namespace Argal;

final class Validator
{
    public const CONTENT_STATUSES = ['draft', 'in_review', 'approved', 'published', 'archived'];

    public const PROJECT_STATUSES = ['proposed', 'upcoming', 'ongoing', 'completed', 'on_hold', 'cancelled'];

    public const ENQUIRY_FORM_TYPES = [
        // Canonical 8 client-required flows
        'government_psu',
        'project_epc',
        'investor_funding',
        'international_business',
        'vendor_contractor',
        'technology_partner',
        'careers_recruitment',
        'general_corporate',
        // Legacy aliases preserved for backward compatibility
        'corporate_enquiry',
        'project_enquiry',
        'investor_enquiry',
        'client_enquiry',
        'epc_partnership',
        'vendor_registration',
        'supplier_registration',
        'career_application',
    ];

    private const ALLOWED_TRANSITIONS = [
        'draft'     => ['in_review', 'archived'],
        'in_review' => ['draft', 'approved', 'archived'],
        'approved'  => ['in_review', 'published', 'archived'],
        'published' => ['archived', 'in_review'],
        'archived'  => ['draft'],
    ];

    public static function slug(string $value): bool
    {
        return (bool) preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value);
    }

    public static function email(string $value): bool
    {
        return filter_var(trim($value), FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function phone(string $value): bool
    {
        $clean = preg_replace('/[^0-9]/', '', $value) ?? '';
        return strlen($clean) >= 7 && strlen($clean) <= 15;
    }

    public static function canTransitionStatus(string $from, string $to, array $user): array
    {
        if (!in_array($from, self::CONTENT_STATUSES, true) || !in_array($to, self::CONTENT_STATUSES, true)) {
            return ['ok' => false, 'error' => 'Invalid content status value.'];
        }
        if ($from === $to) {
            return ['ok' => true];
        }
        $allowed = self::ALLOWED_TRANSITIONS[$from] ?? [];
        if (!in_array($to, $allowed, true)) {
            return ['ok' => false, 'error' => "Transition from '{$from}' to '{$to}' is not allowed."];
        }
        if ($to === 'published' && !Auth::canPublish($user)) {
            return ['ok' => false, 'error' => 'Only authorized reviewer/admin roles may publish content.'];
        }
        if ($to === 'approved' && !Auth::userCan($user, 'content.approve')) {
            return ['ok' => false, 'error' => 'Only authorized reviewer/admin roles may approve content.'];
        }
        return ['ok' => true];
    }

    public static function validateProjectStatus(string $projectStatus, ?string $awardStatus = null): array
    {
        if (!in_array($projectStatus, self::PROJECT_STATUSES, true)) {
            return ['ok' => false, 'error' => "Invalid project status '{$projectStatus}'."];
        }
        if ($projectStatus === 'proposed' && $awardStatus !== null && !in_array($awardStatus, ['', 'none'], true)) {
            return ['ok' => false, 'error' => 'Proposed projects cannot carry an awarded/contract_signed status until confirmed.'];
        }
        return ['ok' => true];
    }

    public static function validateEnquiry(array $input, bool $requireConsent = false): array
    {
        $errors = [];
        $formType = trim((string) ($input['form_type'] ?? ''));
        if (!in_array($formType, self::ENQUIRY_FORM_TYPES, true)) {
            $errors['form_type'] = 'Invalid enquiry form type.';
        }
        if (trim((string) ($input['full_name'] ?? '')) === '') {
            $errors['full_name'] = 'Full name is required.';
        }
        if (!self::email((string) ($input['email'] ?? ''))) {
            $errors['email'] = 'A valid email address is required.';
        }
        $phone = trim((string) ($input['phone'] ?? ''));
        if ($phone !== '' && !self::phone($phone)) {
            $errors['phone'] = 'Please enter a valid phone number (7–15 digits).';
        }
        if (trim((string) ($input['message'] ?? '')) === '') {
            $errors['message'] = 'Message is required.';
        }
        if ($requireConsent && empty($input['consent'])) {
            $errors['consent'] = 'Privacy & consent acknowledgement is required.';
        }
        return empty($errors) ? ['ok' => true, 'errors' => []] : ['ok' => false, 'errors' => $errors];
    }

    public static function validateUpload(array $file, array $allowedExts = ['pdf', 'doc', 'docx'], int $maxBytes = 5242880): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Upload failed.'];
        }
        if (($file['size'] ?? 0) > $maxBytes) {
            return ['ok' => false, 'error' => 'File exceeds maximum allowed size.'];
        }
        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            return ['ok' => false, 'error' => 'File extension not permitted.'];
        }
        $allowedMimes = [
            'pdf'  => ['application/pdf'],
            'doc'  => ['application/msword', 'application/octet-stream'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png'  => ['image/png'],
            'webp' => ['image/webp'],
        ];
        if (!empty($file['tmp_name']) && is_file($file['tmp_name']) && function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
            if ($finfo) {
                finfo_close($finfo);
            }
            if ($mime !== false && isset($allowedMimes[$ext]) && !in_array($mime, $allowedMimes[$ext], true)) {
                return ['ok' => false, 'error' => "File content type '{$mime}' does not match .{$ext}."];
            }
        }
        return ['ok' => true, 'ext' => $ext];
    }
}
