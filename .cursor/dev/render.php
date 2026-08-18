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

// Minimal preview-only stylesheet. The real theme's CSS/JS are not part of this
// repo, so without this the raw fragment renders as an unbounded single column
// with screen-filling placeholder graphics. This is a dev-preview aid only; it
// does not ship with, or modify, the `site` template.
echo <<<CSS
<style>
  :root { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
  body { margin: 0; padding: 24px; max-width: 1180px; margin-inline: auto;
         color: #1f2733; background: #f6f8fb; line-height: 1.5; }
  img, svg { max-width: 160px; height: auto; vertical-align: middle; }
  a { color: #2f6fed; text-decoration: none; }
  a:hover { text-decoration: underline; }
  h1, h2, h3, h4 { color: #111827; }
  ul { padding-left: 1.1rem; }
  .preview-banner {
    background: #111827; color: #fff; padding: 10px 16px; border-radius: 8px;
    margin-bottom: 20px; font-size: 14px;
  }
  .preview-banner strong { color: #ffd166; }
</style>
CSS;
echo "</head>\n<body>\n";
echo "<div class=\"preview-banner\">Cloud Agent local preview of <strong>site</strong> — "
   . "theme CSS/JS and product images are intentionally not in this repo; "
   . "images shown are placeholders.</div>\n";

require $templatePath;

echo "\n</body>\n</html>\n";
