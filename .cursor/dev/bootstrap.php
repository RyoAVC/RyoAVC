<?php
/**
 * Local preview bootstrap for the `site` template.
 *
 * The repository ships a single PHP theme fragment (`site`) extracted from a
 * larger Turkish e-commerce application. That app's real backend (database,
 * settings tables, helper library) is not part of this repo, so this file
 * provides lightweight stand-ins so the template can be rendered locally for
 * development previews. It fabricates NO application logic beyond the small
 * amount required to exercise the template end to end.
 *
 * Nothing here is imported by the template in production; it exists purely as
 * dev tooling under .cursor/dev.
 */

declare(strict_types=1);

// PDO::FETCH_ASSOC is referenced by the template. Define a fallback so the
// preview works even on a PHP build without the pdo extension.
if (!class_exists('PDO')) {
    class PDO
    {
        const FETCH_ASSOC = 2;
    }
}

/* -------------------------------------------------------------------------
 * Global settings the template expects to be in scope.
 * ---------------------------------------------------------------------- */

$ayar = [
    'siteadi'  => 'Demo Mağaza',
    'sitekey'  => 'demo, mağaza, e-ticaret, alışveriş',
    'sitedesc' => 'Cloud Agent geliştirme ortamı için örnek e-ticaret vitrini.',
];

$tema = [
    't1'  => 'Fırsat Ürünleri',
    't2'  => 'Popüler Ürünler',
    't4'  => 'Size Özel',
    't5'  => 'Yeni Ürünler',
    't13' => 'Müşteri Yorumları',
];

$sitetemasi = '/theme';                     // base path for theme assets
$url        = 'http://localhost:8000/';     // canonical page URL

/* -------------------------------------------------------------------------
 * Helper functions used by the template.
 * ---------------------------------------------------------------------- */

if (!function_exists('urunfiyatbelirle')) {
    /**
     * Resolve the price to display for a product.
     *
     * @param mixed $kdv    tax flag (unused in preview)
     * @param mixed $idurum discount active flag ("1" = on sale)
     * @param mixed $fiyat  base price
     * @param mixed $ifiyat discounted price
     */
    function urunfiyatbelirle($kdv, $idurum, $fiyat, $ifiyat): string
    {
        $onSale = ((string) $idurum === '1') && (float) $ifiyat > 0;
        $price  = $onSale ? (float) $ifiyat : (float) $fiyat;

        return number_format($price, 2, ',', '.') . ' &#8378;';
    }
}

if (!function_exists('yuzdeHesaplama')) {
    /**
     * Compute the discount percentage between base and discounted price.
     */
    function yuzdeHesaplama($fiyat, $ifiyat): string
    {
        $fiyat  = (float) $fiyat;
        $ifiyat = (float) $ifiyat;
        if ($fiyat <= 0 || $ifiyat <= 0 || $ifiyat >= $fiyat) {
            return '';
        }

        return '-%' . (int) round(100 - ($ifiyat / $fiyat * 100));
    }
}

/* -------------------------------------------------------------------------
 * Minimal fake data source mimicking the subset of PDO the template uses.
 * ---------------------------------------------------------------------- */

final class PreviewStatement
{
    /** @var array<int,array<string,mixed>> */
    private array $rows;

    /** @param array<int,array<string,mixed>> $rows */
    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function execute(): bool
    {
        return true;
    }

    /** @return array<int,array<string,mixed>> */
    public function fetchAll(int $mode = 0): array
    {
        return $this->rows;
    }

    /** Returns the first column of the first row (used for COUNT(*) queries). */
    public function fetchColumn()
    {
        if ($this->rows === []) {
            return 0;
        }
        $first = reset($this->rows);

        return is_array($first) ? reset($first) : $first;
    }
}

final class PreviewDb
{
    /** @var array<string,array<int,array<string,mixed>>> */
    private array $tables;

    public function __construct()
    {
        $this->tables = PreviewData::all();
    }

    public function query(string $sql): PreviewStatement
    {
        return new PreviewStatement($this->rowsFor($sql));
    }

    public function prepare(string $sql): PreviewStatement
    {
        // Only COUNT(*) queries are prepared by the template.
        if (stripos($sql, 'count(') !== false) {
            $table = $this->tableName($sql);
            $count = count($this->tables[$table] ?? []);

            return new PreviewStatement([[$count]]);
        }

        return new PreviewStatement($this->rowsFor($sql));
    }

    /** @return array<int,array<string,mixed>> */
    private function rowsFor(string $sql): array
    {
        $table = $this->tableName($sql);
        $rows  = $this->tables[$table] ?? [];

        if (preg_match('/limit\s+(\d+)/i', $sql, $m)) {
            $rows = array_slice($rows, 0, (int) $m[1]);
        }

        return $rows;
    }

    private function tableName(string $sql): string
    {
        if (preg_match('/from\s+([a-z_][a-z0-9_]*)/i', $sql, $m)) {
            return strtolower($m[1]);
        }

        return '';
    }
}

require __DIR__ . '/data.php';

$ozy = new PreviewDb();
