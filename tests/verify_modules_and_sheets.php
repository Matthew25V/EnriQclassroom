<?php
/**
 * Verification Script for New SHS ICT Learning Modules & Downloadable PDF Sheets
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden: CLI execution only.');
}

require_once dirname(__DIR__) . '/bootstrap.php';

use EnriKlassroom\Config\Database;
use EnriKlassroom\Models\LearningModule;
use EnriKlassroom\Models\LearningSheet;

$appUrl = preg_replace('/\/index\.php$/i', '', rtrim(env('APP_URL', 'http://localhost/enriklassroom'), '/'));
$pdo = Database::pdo();

function verifyHttp(string $url, string $method = 'GET', array $post = [], ?string $cookieFile = null): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    if ($cookieFile) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $hdrLen = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $ct = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    return [
        'code'         => $code,
        'content_type' => (string)$ct,
        'headers'      => $raw ? substr($raw, 0, $hdrLen) : '',
        'body'         => $raw ? substr($raw, $hdrLen) : '',
    ];
}

function assertCheck(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "  [FAIL] {$msg}\n");
        exit(1);
    }
    echo "  [PASS] {$msg}\n";
}

echo "=================================================================\n";
echo "  SHS ICT LEARNING MODULES & SHEETS VERIFICATION                 \n";
echo "=================================================================\n\n";

$expectedSlugs = [
    'number-systems-binary-logic',
    'computer-software-types-licensing',
    'pc-assembly-esd-safety-css',
    'file-management-cli-disk-utilities',
    'lan-networking-ip-cabling-basics',
    'word-processing-academic-documents',
    'database-management-tables-queries',
    'information-literacy-copyright-ai-ethics',
    'network-os-troubleshooting-preventive-maintenance',
    'web-design-html-css-js-foundations',
];

$hubPage = verifyHttp($appUrl . '/learning-hub.php');
assertCheck($hubPage['code'] === 200, 'learning-hub.php returned HTTP 200');
foreach ($expectedSlugs as $slug) {
    $mod = LearningModule::findBySlug($slug);
    assertCheck($mod !== null && $mod['publication_status'] === 'published', "DB Module published: {$slug}");
    $modPage = verifyHttp($appUrl . '/learning-module.php?slug=' . urlencode($slug));
    assertCheck($modPage['code'] === 200 && str_contains($modPage['body'], '<h2 class="lesson-heading">'), "Rendered lesson HTTP 200: {$slug}");
}

$sheetsPage = verifyHttp($appUrl . '/learning-sheets.php');
assertCheck($sheetsPage['code'] === 200 && str_contains($sheetsPage['body'], 'All Sheets'), 'learning-sheets.php with category pills returned HTTP 200');

// Log in as seeded student to test protected downloads
$cookie = tempnam(sys_get_temp_dir(), 'shs_dl_');
try {
    $loginGet = verifyHttp($appUrl . '/login.php', 'GET', [], $cookie);
    preg_match('/name=["\']csrf_token["\']\s+value=["\']([^"\']+)["\']/i', $loginGet['body'], $m);
    $csrf = $m[1] ?? '';
    assertCheck($csrf !== '', 'Extracted login CSRF token');

    $loginPost = verifyHttp($appUrl . '/login.php', 'POST', [
        'email'      => 'student@enriklassroom.local',
        'password'   => 'Student@123',
        'csrf_token' => $csrf,
    ], $cookie);
    assertCheck($loginPost['code'] === 302, 'Authenticated student login for download test');

    $allSheets = LearningSheet::allPublished();
    $newFilePaths = [
        'shs_binary_conversion_worksheet.pdf',
        'shs_pc_assembly_checklist.pdf',
        'shs_os_cli_reference.pdf',
        'shs_networking_cabling_sheet.pdf',
        'shs_word_processing_worksheet.pdf',
        'shs_database_design_worksheet.pdf',
        'shs_cyber_hygiene_worksheet.pdf',
        'shs_troubleshooting_worksheet.pdf',
        'shs_web_programming_cheatsheet.pdf',
    ];

    $verifiedNew = 0;
    foreach ($allSheets as $sheet) {
        if (in_array($sheet['file_path'], $newFilePaths, true)) {
            $dl = verifyHttp($appUrl . '/download-sheet.php?id=' . (int)$sheet['sheet_id'], 'GET', [], $cookie);
            $isPdf = ($dl['code'] === 200 && stripos($dl['content_type'], 'application/pdf') !== false && str_starts_with($dl['body'], '%PDF-1.4'));
            assertCheck($isPdf, "Protected PDF download verified ({$sheet['file_path']}, " . strlen($dl['body']) . " bytes)");
            $verifiedNew++;
        }
    }
    assertCheck($verifiedNew === 9, "All 9 new SHS ICT PDF sheets verified downloadable ({$verifiedNew}/9)");
} finally {
    if (file_exists($cookie)) {
        @unlink($cookie);
    }
}

echo "\nALL SHS ICT MODULE & PDF DOWNLOAD CHECKS PASSED!\n";
