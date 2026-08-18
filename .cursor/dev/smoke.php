<?php
/**
 * Smoke test for the `site` preview harness.
 *
 * Renders the template in-process (no HTTP server needed) and asserts that the
 * dynamic, PHP-driven parts of the page actually executed: settings, product
 * data, computed prices/discounts and customer comments all appear, and no raw
 * `<?php` markers leaked into the output.
 *
 * Usage:  php .cursor/dev/smoke.php
 * Exit code 0 = pass, 1 = fail.
 */

declare(strict_types=1);

ob_start();
require __DIR__ . '/render.php';
$html = (string) ob_get_clean();

$checks = [
    'settings: site name'        => 'Demo Mağaza',
    'section title (tema)'       => 'Fırsat Ürünleri',
    'product name (urunler)'     => 'Kablosuz Kulaklık',
    'category name (kategoriler)' => 'Elektronik',
    'tag name (etiketler)'       => 'Kulaklık',
    'comment author (gyorum)'    => 'Ahmet Y.',
    'formatted price helper'     => '899,90',
    'discount percent helper'    => '-%',
];

$failures = [];
foreach ($checks as $label => $needle) {
    if (!str_contains($html, $needle)) {
        $failures[] = "missing expected content [$label]: \"$needle\"";
    }
}

// The template must be fully evaluated: no un-executed PHP should remain.
if (str_contains($html, '<?php')) {
    $failures[] = 'raw "<?php" found in output (template was not executed)';
}

$len = strlen($html);
if ($len < 50_000) {
    $failures[] = "rendered output unexpectedly small ($len bytes)";
}

if ($failures !== []) {
    fwrite(STDERR, "SMOKE TEST FAILED\n");
    foreach ($failures as $f) {
        fwrite(STDERR, "  - $f\n");
    }
    exit(1);
}

fwrite(STDOUT, "SMOKE TEST PASSED — rendered $len bytes, " . count($checks) . " content checks OK\n");
exit(0);
