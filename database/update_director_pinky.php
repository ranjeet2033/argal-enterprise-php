<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

$pdo = Database::connection();

$pid = (int) $pdo->query("SELECT id FROM pages WHERE route_path = '/about/board-leadership' AND locale = 'en' LIMIT 1")->fetchColumn();
if ($pid <= 0) {
    fwrite(STDERR, "board-leadership page not found.\n");
    exit(1);
}

$pinkyHeading = 'Pinky Argal — Director, Board of Directors';
$pinkyBody = "Pinky Argal serves as a Director on the Board of Argal Renewable Energy & Infrastructure Development Pvt. Ltd.\n\n"
    . "As a member of the company's Board of Directors, she is part of the corporate governance and leadership structure of the organization, contributing to its long-term vision, organizational development and strategic growth.\n\n"
    . "Her association with the company reflects the organization's commitment to responsible corporate governance and long-term business development.";

$ins = $pdo->prepare(
    "INSERT INTO page_sections (page_id, section_key, block_type, heading, content_json, sort_order, status)
     VALUES (:pid, 'director-pinky-argal', 'content', :h, :cj, 2, 'draft')
     ON DUPLICATE KEY UPDATE heading = VALUES(heading), content_json = VALUES(content_json), sort_order = 2"
);
$ins->execute([
    ':pid' => $pid,
    ':h'   => $pinkyHeading,
    ':cj'  => json_encode(['body' => $pinkyBody, 'project_filter' => 'All'], JSON_UNESCAPED_UNICODE),
]);

// Move capabilities section below both director profiles
$funcs = "Anil Argal (Founder, Chairman, MD & CEO) — B.Tech (Civil Engineering), MBA (Sustainability & Renewable Energy); ~12 years in solar EPC, project execution & infrastructure development.\n"
    . "Pinky Argal (Director, Board of Directors) — Corporate governance, organizational development, and strategic growth stewardship.\n"
    . "Projects & Engineering Leadership — Renewable generation, HV/EHV transmission, and civil infrastructure delivery.\n"
    . "Finance & Structuring Leadership — Project finance, SPV governance, capital allocation, and risk oversight.\n"
    . "Independent Governance Oversight — Statutory compliance, ethics, audit review, and stakeholder transparency.";

$upd = $pdo->prepare(
    "UPDATE page_sections SET content_json = JSON_SET(content_json, '$.body', :b), sort_order = 3
     WHERE page_id = :pid AND section_key = 'capabilities'"
);
$upd->execute([':b' => $funcs, ':pid' => $pid]);
$pdo->exec("UPDATE page_sections SET sort_order = 4 WHERE page_id = {$pid} AND section_key = 'safety'");

echo "OK: Added Pinky Argal (Director, Board of Directors) to /about/board-leadership.\n";
