<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Auth;
use Argal\Database;
use Argal\Env;

$pdo = Database::connection();

// 1. Roles
$roleDefs = [
    ['super_admin', 'Super Administrator', 'Full system access including user/role management and publishing.'],
    ['editor', 'Content Editor', 'Create and edit drafts, submit for review, manage media. Cannot publish directly.'],
    ['reviewer', 'Content Reviewer / Approver', 'Review, approve, and publish authorized corporate content.'],
    ['hr_manager', 'HR Manager', 'Manage job openings and review career applications.'],
    ['viewer', 'Read-Only Viewer', 'Inspect content and audit logs without mutation rights.'],
    ['investor_portal_user', 'Investor Portal User (Future)', 'Reserved role for future secure investor portal.'],
    ['vendor_portal_user', 'Vendor Portal User (Future)', 'Reserved role for future vendor/contractor portal.'],
];
$roleStmt = $pdo->prepare(
    "INSERT IGNORE INTO roles (slug, name, description, permissions_json, is_system)
     VALUES (:slug, :name, :desc, :perms, 1)"
);
foreach ($roleDefs as [$slug, $name, $desc]) {
    $roleStmt->execute([
        ':slug'  => $slug,
        ':name'  => $name,
        ':desc'  => $desc,
        ':perms' => json_encode(Auth::ROLE_PERMISSIONS[$slug] ?? []),
    ]);
}
echo "Seeded roles.\n";

// 2. Bootstrap Admin User ONLY if ADMIN_PASSWORD_HASH is explicitly provided in .env
$adminHash = Env::get('ADMIN_PASSWORD_HASH', '');
$adminEmail = strtolower(trim(Env::get('ADMIN_EMAIL', 'argalrenewableenergy@gmail.com')));
if ($adminHash !== '') {
    $roleId = (int) $pdo->query("SELECT id FROM roles WHERE slug = 'super_admin'")->fetchColumn();
    $uStmt = $pdo->prepare(
        "INSERT IGNORE INTO users (role_id, email, full_name, password_hash, status)
         VALUES (:rid, :email, 'Argal Super Admin', :hash, 'active')"
    );
    $uStmt->execute([':rid' => $roleId, ':email' => $adminEmail, ':hash' => $adminHash]);
    echo "Ensured bootstrap admin user: {$adminEmail}\n";
} else {
    echo "Skipped bootstrap admin user (set ADMIN_PASSWORD_HASH in .env to create securely).\n";
}

// 3. Existing 5 image assets in assets/images/
$assets = [
    ['hero-campus', 'campus.jpg', 'assets/images/campus.jpg', 'Renewable Energy Campus Concept Visual'],
    ['solar-wind-hybrid', 'solar_wind.jpg', 'assets/images/solar_wind.jpg', 'Solar and Wind Renewable Energy Visual'],
    ['bess-storage', 'bess.jpg', 'assets/images/bess.jpg', 'Battery Energy Storage Systems (BESS) Visual'],
    ['highway-bridge', 'bridge.jpg', 'assets/images/bridge.jpg', 'Highway, Bridge and Civil Infrastructure Visual'],
    ['hv-substation', 'substation.jpg', 'assets/images/substation.jpg', 'High-Voltage GIS/AIS Substation Visual'],
];
$mediaStmt = $pdo->prepare(
    "INSERT IGNORE INTO media_assets (slug, filename, original_name, storage_path, mime_type, file_size_bytes, width_px, height_px, alt_text, visibility, status, verification_status)
     VALUES (:slug, :fn, :orig, :path, 'image/jpeg', :sz, 1280, 720, :alt, 'public', 'published', 'verified')"
);
foreach ($assets as [$slug, $fn, $path, $alt]) {
    $full = dirname(__DIR__) . '/' . $path;
    $sz = is_file($full) ? (int) filesize($full) : 0;
    $mediaStmt->execute([':slug' => $slug, ':fn' => $fn, ':orig' => $fn, ':path' => $path, ':sz' => $sz, ':alt' => $alt]);
}
echo "Seeded 5 existing media assets.\n";

// 4. Project Categories
$cats = [
    ['solar', 'Solar', 1],
    ['wind', 'Wind', 2],
    ['bess', 'BESS', 3],
    ['hybrid', 'Hybrid', 4],
    ['infrastructure', 'Infrastructure', 5],
    ['international', 'International', 6],
];
$catStmt = $pdo->prepare("INSERT IGNORE INTO project_categories (slug, name, sort_order) VALUES (:s, :n, :o)");
foreach ($cats as [$s, $n, $o]) {
    $catStmt->execute([':s' => $s, ':n' => $n, ':o' => $o]);
}

// 5. Project Locations (India + target corridors only — no fake office addresses)
$locs = [
    ['india-primary', 'IND', 'India', 'Site Under Evaluation', null, 0],
    ['international-corridors', 'INT', 'International', 'Target Markets: Africa, Middle East & Asia', null, 1],
];
$locStmt = $pdo->prepare(
    "INSERT IGNORE INTO project_locations (slug, country_code, country_name, state_region, city_site, is_target_market)
     VALUES (:s, :cc, :cn, :sr, :cs, :tm)"
);
foreach ($locs as [$s, $cc, $cn, $sr, $cs, $tm]) {
    $locStmt->execute([':s' => $s, ':cc' => $cc, ':cn' => $cn, ':sr' => $sr, ':cs' => $cs, ':tm' => $tm]);
}

// 6. Existing Proposed 250 MW Solar Project (strictly Proposed, award_status NULL)
$solarCatId = (int) $pdo->query("SELECT id FROM project_categories WHERE slug = 'solar'")->fetchColumn();
$indiaLocId = (int) $pdo->query("SELECT id FROM project_locations WHERE slug = 'india-primary'")->fetchColumn();
$campusMediaId = (int) $pdo->query("SELECT id FROM media_assets WHERE slug = 'hero-campus'")->fetchColumn();

$projStmt = $pdo->prepare(
    "INSERT IGNORE INTO projects (slug, locale, category_id, location_id, name, project_status, award_status, capacity_label, description, scope_summary, technical_summary, cover_media_id, is_demo, is_featured, status, seo_title, seo_description)
     VALUES (:slug, 'en', :cat, :loc, :name, :pst, NULL, :cap, :desc, :scope, :tech, :mid, 0, 1, 'draft', :st, :sd)"
);
$projStmt->execute([
    ':slug'  => 'proj-250mw-solar',
    ':cat'   => $solarCatId,
    ':loc'   => $indiaLocId,
    ':name'  => 'Proposed 250 MW Utility-Scale Solar Power Project',
    ':pst'   => 'proposed',
    ':cap'   => '250 MW (Proposed)',
    ':desc'  => 'Utility-scale ground-mounted solar photovoltaic generation opportunity strictly labelled PROPOSED pending verified records.',
    ':scope' => 'Concept feasibility, land & grid-connectivity assessment, detailed engineering, solar EPC, pooling substation, and O&M planning.',
    ':tech'  => 'Utility-scale bifacial PV architecture, single-axis tracker evaluation, HV pooling switchyard (subject to final DPR & grid approval).',
    ':mid'   => $campusMediaId,
    ':st'    => 'Proposed 250 MW Utility-Scale Solar Power Project | Argal',
    ':sd'    => 'Strictly labelled PROPOSED utility-scale solar opportunity pending formal verification and approval.',
]);
echo "Seeded project categories, locations, and Proposed 250 MW entry (draft/proposed).\n";

// 7. Generic DEMO/DRAFT Job Opening (no fabricated real vacancy)
$jobStmt = $pdo->prepare(
    "INSERT IGNORE INTO job_openings (slug, locale, title, department, location_label, employment_type, summary, is_demo, status)
     VALUES ('demo-lead-solar-bess-engineer', 'en', '[DEMO/DRAFT] Lead Solar & BESS Electrical Engineer', 'Renewable Energy', '[Editable Location]', 'full_time', 'Generic DEMO/DRAFT indicative role template pending verified HR job description.', 1, 'draft')"
);
$jobStmt->execute();

// 8. Legal Page Drafts
$legalDefs = [
    ['privacy-policy', 'Privacy Policy (Draft)'],
    ['terms-conditions', 'Terms & Conditions (Draft)'],
    ['disclaimer', 'Corporate Disclaimer (Draft)'],
    ['cookie-policy', 'Cookie Policy (Draft)'],
];
$legalStmt = $pdo->prepare(
    "INSERT IGNORE INTO legal_pages (slug, locale, title, body, version_label, status)
     VALUES (:s, 'en', :t, :b, '1.0-draft', 'draft')"
);
foreach ($legalDefs as [$s, $t]) {
    $legalStmt->execute([
        ':s' => $s,
        ':t' => $t,
        ':b' => '[Editable Legal Draft — Replace with counsel-approved text prior to publication.]',
    ]);
}

// 9. Form Routing Rules for all 8 enquiry form types
$defaultEmail = Env::get('CONTACT_EMAIL', 'argalrenewableenergy@gmail.com');
$formTypes = [
    'corporate_enquiry',
    'project_enquiry',
    'investor_enquiry',
    'client_enquiry',
    'epc_partnership',
    'vendor_registration',
    'supplier_registration',
    'career_application',
];
$routeStmt = $pdo->prepare(
    "INSERT IGNORE INTO form_routing_rules (form_type, recipient_emails, auto_reply_subject, is_active)
     VALUES (:ft, :email, :subj, 1)"
);
foreach ($formTypes as $ft) {
    $routeStmt->execute([
        ':ft'    => $ft,
        ':email' => $defaultEmail,
        ':subj'  => 'Thank you for contacting Argal Renewable Energy & Infrastructure',
    ]);
}

// 10. Site-Wide Settings
$settings = [
    ['contact', 'company_name', 'Argal Renewable Energy & Infrastructure Development Pvt. Ltd.', 'string', 1],
    ['contact', 'company_email', $defaultEmail, 'email', 1],
    ['contact', 'company_phone', '[Editable Placeholder — Verified Phone Pending]', 'string', 1],
    ['contact', 'company_address', '[Editable Placeholder — Registered Office Address Pending Verification]', 'text', 1],
    ['seo', 'canonical_domain', 'https://argalrenewableenergy.com', 'url', 1],
    ['i18n', 'active_locales', '["en","hi"]', 'json', 1],
    ['i18n', 'future_locales', '["ar","fr","sw"]', 'json', 1],
    ['mail', 'domain_readiness_status', 'pending_provider_configuration', 'string', 0],
];
$setStmt = $pdo->prepare(
    "INSERT IGNORE INTO site_settings (setting_group, setting_key, setting_value, value_type, is_public)
     VALUES (:g, :k, :v, :t, :p)"
);
foreach ($settings as [$g, $k, $v, $t, $p]) {
    $setStmt->execute([':g' => $g, ':k' => $k, ':v' => $v, ':t' => $t, ':p' => $p]);
}

// 11. Investor Enquiry Categories
$invCats = [
    ['equity-co-investment', 'Equity / Co-Investment', 'Direct SPV or platform equity participation.', 1],
    ['debt-project-finance', 'Debt / Project Finance', 'Senior debt, green bonds, or DFI lending.', 2],
    ['strategic-partnership', 'Strategic Partnership', 'Joint development or institutional alliance.', 3],
    ['general-ir', 'General Investor Enquiry', 'Corporate information and governance queries.', 4],
];
$invStmt = $pdo->prepare(
    "INSERT IGNORE INTO investor_enquiry_categories (slug, name, description, sort_order)
     VALUES (:s, :n, :d, :o)"
);
foreach ($invCats as [$s, $n, $d, $o]) {
    $invStmt->execute([':s' => $s, ':n' => $n, ':d' => $d, ':o' => $o]);
}

// 12. Future-Ready Extension Endpoints (ALL disabled by default)
$exts = [
    ['investor_portal', 'investor_portal', 'Future Investor Portal Boundary'],
    ['vendor_portal', 'vendor_portal', 'Future Vendor & Contractor Portal Boundary'],
    ['crm_adapter', 'crm', 'Future CRM Webhook Adapter'],
    ['erp_adapter', 'erp', 'Future ERP Sync Adapter'],
    ['ai_copilot', 'ai_copilot', 'Future AI Project/Business Copilot Boundary'],
    ['analytics_export', 'analytics', 'Future Project Analytics & Reporting Boundary'],
    ['dms_verification', 'dms', 'Future Document Submission & Verification Boundary'],
];
$extStmt = $pdo->prepare(
    "INSERT IGNORE INTO integration_endpoints (endpoint_key, integration_type, label, is_enabled)
     VALUES (:k, :t, :l, 0)"
);
foreach ($exts as [$k, $t, $l]) {
    $extStmt->execute([':k' => $k, ':t' => $t, ':l' => $l]);
}

echo "Seed complete (generic DEMO/DRAFT + Proposed 250 MW only; zero fabricated company facts).\n";
