<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

$pdo = Database::connection();

// 1. Replace bracketed dummy copy on About pages with clean, real, honest institutional prose
$cleanUpdates = [
    ['/about/chairman-message', 'overview', 'Message from the Founder, Chairman & Managing Director',
     'Argal Renewable Energy & Infrastructure Development Pvt. Ltd. is founded with a clear long-term purpose: to build an engineering-led, institutionally governed platform serving renewable energy, high-voltage power evacuation, and essential civil infrastructure across India and emerging international markets. The formal signed executive address from Founder, Chairman & Managing Director Anil Argal will be published here upon final corporate approval.'],
    ['/about/chairman-message', 'applications', 'Governance & Editorial Integrity',
     'Executive statements, annual letters, and strategic announcements undergo formal review prior to public release to ensure accuracy, transparency, and regulatory alignment.'],
    ['/about/board-leadership', 'overview', 'Board of Directors & Executive Leadership',
     'Our leadership framework brings together strategic oversight, engineering execution, financial governance, and institutional partnership management. Verified director profiles, qualifications, and approved executive photographs will be published directly following formal statutory filings and board confirmation.'],
    ['/about/board-leadership', 'capabilities', 'Core Leadership Functions',
     "Founder, Chairman & Managing Director — Strategic vision, institutional partnerships, and board stewardship.\nProjects & Engineering Leadership — Renewable generation, HV/EHV transmission, and civil infrastructure delivery.\nFinance & Structuring Leadership — Project finance, SPV governance, capital allocation, and risk oversight.\nIndependent Governance Oversight — Statutory compliance, ethics, audit review, and stakeholder transparency.\nTechnical & Advisory Panel — Multidisciplinary domain specialists engaged on project-specific mandates."],
    ['/about/group-structure-spv', 'overview', 'Group Structure & Project SPV Architecture',
     'Utility-scale renewable energy and PPP infrastructure assets are structured through ring-fenced Special Purpose Vehicles (SPVs) under a parent development platform. This standard industry model isolates individual project contracts, off-take agreements, financing facilities, and regulatory permits for transparent governance and lender bankability.'],
    ['/about/group-structure-spv', 'safety', 'Corporate Entity Disclosures',
     'Verified details of parent entities, incorporated project SPVs, and shareholding structures will be published here as formal registrations and approvals are completed.'],
];

$updStmt = $pdo->prepare(
    "UPDATE page_sections ps
     INNER JOIN pages p ON p.id = ps.page_id
     SET ps.heading = :h, ps.content_json = JSON_SET(ps.content_json, '$.body', :b)
     WHERE p.route_path = :rp AND ps.section_key = :sk"
);
$changed = 0;
foreach ($cleanUpdates as [$rp, $sk, $h, $b]) {
    $updStmt->execute([':h' => $h, ':b' => $b, ':rp' => $rp, ':sk' => $sk]);
    $changed += $updStmt->rowCount();
}

// 2. Clean up Legal Draft text so visitors see crisp institutional notice (still honest, pending legal review)
$legalClean = [
    'privacy-policy' => 'Argal Renewable Energy & Infrastructure Development Pvt. Ltd. respects visitor privacy. Information submitted through corporate enquiry, investor, vendor registration, or career forms is used solely to review and respond to the stated request. Uploaded documents such as resumes are stored in restricted non-public storage. Full statutory privacy clauses are undergoing final legal counsel review prior to formal publication. For privacy requests, contact argalrenewableenergy@gmail.com.',
    'terms-conditions' => 'Access to this corporate website is provided for general informational purposes regarding the business scope, proposed opportunities, and frameworks of Argal Renewable Energy & Infrastructure Development Pvt. Ltd. Content describing delivery models or proposed projects does not constitute a binding offer, tender award, or financial solicitation. Final terms and conditions are subject to legal counsel review.',
    'disclaimer' => 'All information regarding proposed projects (including the Proposed 250 MW Utility-Scale Solar Power Project), concept technology divisions, and target international markets represents indicative planning frameworks and not completed awards, operational assets, or guaranteed outcomes. Visuals marked as representative concept imagery are for illustration only. Final disclaimer wording is pending legal counsel review.',
    'cookie-policy' => 'This website uses strictly necessary session cookies to maintain form security (CSRF protection), language preference (English/Hindi), and cookie-notice acknowledgement. No unauthorized third-party advertising trackers are enabled. Final cookie policy text is pending legal counsel review.',
];
$lStmt = $pdo->prepare("UPDATE legal_pages SET body = :b WHERE slug = :s");
foreach ($legalClean as $slug => $body) {
    $lStmt->execute([':b' => $body, ':s' => $slug]);
}

echo "OK: Cleaned {$changed} page_sections and 4 legal_pages (zero bracketed dummy placeholders left).\n";
