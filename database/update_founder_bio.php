<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

$pdo = Database::connection();

$bioHeading = 'Anil Argal — Founder, Chairman, Managing Director & Chief Executive Officer (CEO)';
$bioBody = "Anil Argal is an entrepreneur, business leader and renewable energy professional with approximately 12 years of experience in the solar EPC industry, project execution, project management, business development and infrastructure development.\n\n"
    . "He holds a Bachelor of Technology (B.Tech) in Civil Engineering and an MBA in Business Administration, with specialization in Sustainability and Renewable Energy.\n\n"
    . "With extensive exposure to large-scale renewable energy projects, multi-location project execution, commercial management, stakeholder coordination and business development, he brings a strong combination of technical expertise and strategic leadership.\n\n"
    . "As the Founder and Chairman of Argal Renewable Energy & Infrastructure Development Pvt. Ltd., his vision is to build a diversified, internationally recognized energy and infrastructure development group.\n\n"
    . "Under his leadership, the company aims to develop and deliver sustainable, innovative and integrated solutions across solar energy, wind energy, battery energy storage, hybrid power, green hydrogen, power infrastructure and other infrastructure sectors.\n\n"
    . "Leadership Philosophy: Building long-term partnerships, creating sustainable value, delivering quality infrastructure and contributing to India's and the global energy transition.";

$upd = $pdo->prepare(
    "UPDATE page_sections ps
     INNER JOIN pages p ON p.id = ps.page_id
     SET ps.heading = :h, ps.content_json = JSON_SET(ps.content_json, '$.body', :b)
     WHERE p.route_path = :rp AND ps.section_key = :sk"
);
$upd->execute([':h' => $bioHeading, ':b' => $bioBody, ':rp' => '/about/board-leadership', ':sk' => 'overview']);
$upd->execute([':h' => $bioHeading, ':b' => $bioBody, ':rp' => '/about/chairman-message', ':sk' => 'overview']);

$funcs = "Anil Argal (Founder, Chairman, MD & CEO) — B.Tech (Civil Engineering), MBA (Sustainability & Renewable Energy); ~12 years in solar EPC, project execution & infrastructure development.\n"
    . "Projects & Engineering Leadership — Renewable generation, HV/EHV transmission, and civil infrastructure delivery.\n"
    . "Finance & Structuring Leadership — Project finance, SPV governance, capital allocation, and risk oversight.\n"
    . "Independent Governance Oversight — Statutory compliance, ethics, audit review, and stakeholder transparency.\n"
    . "Technical & Advisory Panel — Multidisciplinary domain specialists engaged on project-specific mandates.";
$upd->execute([':h' => 'Leadership & Executive Functions', ':b' => $funcs, ':rp' => '/about/board-leadership', ':sk' => 'capabilities']);

// Remove preliminary badge on board-leadership now that official founder profile is supplied
$pdo->exec("UPDATE pages SET verification_status = 'verified' WHERE route_path IN ('/about/board-leadership', '/about/chairman-message')");

echo "OK: Updated Anil Argal verified profile on /about/board-leadership and /about/chairman-message.\n";
