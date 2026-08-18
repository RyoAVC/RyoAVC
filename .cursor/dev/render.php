<?php
/**
 * Renders the repository's `site` template through the local preview harness.
 *
 * `site` is an HTML/PHP fragment (it has no <html> wrapper), so we wrap it in a
 * minimal document shell purely for local preview.
 */

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$templatePath = dirname(__DIR__, 2) . '/site';

echo "<!doctype html>\n";
echo "<html lang=\"tr\">\n";
echo "<head>\n<meta charset=\"utf-8\">\n";
echo "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n";

require $templatePath;

echo "\n</body>\n</html>\n";
