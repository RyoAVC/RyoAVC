<?php
/**
 * Router for PHP's built-in server used to preview the `site` template locally:
 *
 *   php -S 0.0.0.0:8000 .cursor/dev/router.php
 *
 * It renders the template through the harness and serves lightweight
 * placeholders for the theme/product assets that are not part of this repo, so
 * the page can be previewed without 404 noise or broken-image spam.
 */

declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

// Placeholder for any image request (products, sliders, theme icons, ...).
if (preg_match('/\.(png|jpe?g|gif|webp|svg|ico|bmp)$/i', $uri)) {
    header('Content-Type: image/svg+xml');
    $label = htmlspecialchars(basename($uri), ENT_QUOTES);
    echo <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400">
  <rect width="400" height="400" fill="#eef1f6"/>
  <circle cx="200" cy="165" r="55" fill="#c7d0de"/>
  <rect x="90" y="255" width="220" height="18" rx="9" fill="#c7d0de"/>
  <text x="200" y="330" font-family="sans-serif" font-size="18" fill="#8a93a3"
        text-anchor="middle">{$label}</text>
</svg>
SVG;
    return true;
}

// Quietly satisfy static asset requests (css/js/fonts) that live outside the repo.
if (preg_match('/\.(css|js|mjs|map|woff2?|ttf|eot|json)$/i', $uri)) {
    http_response_code(204);
    return true;
}

// Everything else renders the template.
require __DIR__ . '/render.php';
return true;
