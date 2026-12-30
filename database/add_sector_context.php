<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

$pdo = Database::connection();
$rePid = (int) $pdo->query("SELECT id FROM pages WHERE route_path='/business/renewable-energy' LIMIT 1")->fetchColumn();
$h2Pid = (int) $pdo->query("SELECT id FROM pages WHERE route_path='/business/green-hydrogen' LIMIT 1")->fetchColumn();

$ins = $pdo->prepare(
    "INSERT INTO page_sections (page_id, section_key, block_type, heading, content_json, sort_order, status)
     VALUES (:pid, 'market-context', 'content', :h, :cj, 6, 'draft')
     ON DUPLICATE KEY UPDATE heading = VALUES(heading), content_json = VALUES(content_json)"
);

if ($rePid > 0) {
    $ins->execute([
        ':pid' => $rePid,
        ':h'   => 'India Energy Transition Context (MNRE / PIB)',
        ':cj'  => json_encode([
            'body' => 'India targets 500 GW of non-fossil electricity capacity by 2030 and has crossed 318 GW (nearly 56% of total installed capacity), meeting its 50% non-fossil capacity NDC milestone ahead of schedule. Enabling measures include ISTS charge waivers for eligible solar, wind, BESS, and pumped hydro storage projects, Green Energy Corridors, and PLI schemes for solar PV modules. Note: Official national sector figures (MNRE / PIB) — not Argal installed capacity.',
            'project_filter' => 'Solar',
        ], JSON_UNESCAPED_UNICODE),
    ]);
}

if ($h2Pid > 0) {
    $ins->execute([
        ':pid' => $h2Pid,
        ':h'   => 'National Green Hydrogen Mission Context (MNRE)',
        ':cj'  => json_encode([
            'body' => 'Approved on January 4, 2023 with an initial financial outlay of ₹19,744 crore (including ₹17,490 crore under the SIGHT incentive program), India\'s National Green Hydrogen Mission targets at least 5 MMT per annum of green hydrogen production capacity by 2030, linked to roughly 125 GW of associated renewable energy capacity and nearly 50 MMT of annual GHG abatement. Note: Official national policy context only — not Argal operational capacity.',
            'project_filter' => 'Hybrid',
        ], JSON_UNESCAPED_UNICODE),
    ]);
}

echo "OK: Added attributed MNRE/PIB sector context to renewable-energy & green-hydrogen.\n";
