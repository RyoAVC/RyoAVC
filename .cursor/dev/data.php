<?php
/**
 * Sample data for the local preview harness. Purely fictional demo content used
 * to render the `site` template without a real database.
 */

declare(strict_types=1);

final class PreviewData
{
    /** @return array<string,array<int,array<string,mixed>>> */
    public static function all(): array
    {
        return [
            'urunler'      => self::products(),
            'kategoriler'  => self::categories(),
            'slider'       => self::sliders(),
            'kampanyalar'  => self::campaigns(),
            'etiketler'    => self::tags(),
            'gyorum'       => self::comments(),
        ];
    }

    /** @return array<int,array<string,mixed>> */
    private static function products(): array
    {
        $catalog = [
            ['Kablosuz Kulaklık',      'kablosuz-kulaklik',      1299.90,  899.90],
            ['Akıllı Saat Pro',        'akilli-saat-pro',        2499.00, 1999.00],
            ['Bluetooth Hoparlör',     'bluetooth-hoparlor',      749.50,  599.50],
            ['Mekanik Klavye',         'mekanik-klavye',          1150.00,  0.0],
            ['Oyuncu Faresi',          'oyuncu-faresi',            499.90,  349.90],
            ['4K Web Kamerası',        '4k-web-kamerasi',          899.00,  0.0],
            ['USB-C Hub 7in1',         'usb-c-hub-7in1',           459.00,  399.00],
            ['Taşınabilir SSD 1TB',    'tasinabilir-ssd-1tb',     1899.00, 1599.00],
            ['Masaüstü Mikrofon',      'masaustu-mikrofon',        999.00,  799.00],
        ];

        $rows = [];
        foreach ($catalog as $i => [$adi, $seo, $fiyat, $ifiyat]) {
            $onSale = $ifiyat > 0;
            $rows[] = [
                'adi'      => $adi,
                'seo'      => $seo,
                'resim'    => ($i + 1) . '.jpg',
                'kdv'      => '18',
                'idurum'   => $onSale ? '1' : '0',
                'fiyat'    => $fiyat,
                'ifiyat'   => $ifiyat,
                'durum'    => '1',
                'sira'     => $i + 1,
            ];
        }

        return $rows;
    }

    /** @return array<int,array<string,mixed>> */
    private static function categories(): array
    {
        $names = ['Elektronik', 'Bilgisayar', 'Ses Sistemleri', 'Aksesuar', 'Oyun'];
        $rows  = [];
        foreach ($names as $i => $name) {
            $rows[] = [
                'adi'   => $name,
                'seo'   => self::slug($name),
                'nikon' => 'cat-' . ($i + 1) . '.png',
                'resim' => ($i + 1) . '.png',
            ];
        }

        return $rows;
    }

    /** @return array<int,array<string,mixed>> */
    private static function sliders(): array
    {
        return [
            ['adi' => 'Yaz İndirimleri', 'link' => '#', 'resim' => 'slide1.jpg'],
            ['adi' => 'Yeni Sezon',      'link' => '#', 'resim' => 'slide2.jpg'],
            ['adi' => 'Süper Fırsatlar', 'link' => '#', 'resim' => 'slide3.jpg'],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    private static function campaigns(): array
    {
        return [
            ['link' => '0', 'seo' => 'bahar-kampanyasi', 'resim' => 'kampanya1.jpg'],
            ['link' => '0', 'seo' => 'kargo-bedava',     'resim' => 'kampanya2.jpg'],
        ];
    }

    /** @return array<int,array<string,mixed>> */
    private static function tags(): array
    {
        $names = ['İndirim', 'Kulaklık', 'Klavye', 'SSD', 'Oyun', 'Aksesuar', 'Kamera'];
        $rows  = [];
        foreach ($names as $name) {
            $rows[] = ['adi' => $name, 'link' => 'etiket/' . self::slug($name)];
        }

        return $rows;
    }

    /** @return array<int,array<string,mixed>> */
    private static function comments(): array
    {
        return [
            [
                'adi'      => 'Ahmet Y.',
                'aciklama' => 'Ürün çok hızlı geldi, kalitesi harika. Kesinlikle tavsiye ederim.',
                'resim'    => 'user1.jpg',
                'stitle'   => '5',
                'tarih'    => '12.03.2024',
            ],
            [
                'adi'      => 'Elif K.',
                'aciklama' => 'Fiyat performans olarak çok başarılı, tekrar alışveriş yapacağım.',
                'resim'    => 'user2.jpg',
                'stitle'   => '4',
                'tarih'    => '28.02.2024',
            ],
            [
                'adi'      => 'Mert D.',
                'aciklama' => 'Paketleme özenliydi, ürün açıklamalarla birebir aynı.',
                'resim'    => 'user3.jpg',
                'stitle'   => '5',
                'tarih'    => '05.02.2024',
            ],
        ];
    }

    private static function slug(string $value): string
    {
        $map = ['ı' => 'i', 'İ' => 'i', 'ş' => 's', 'Ş' => 's', 'ğ' => 'g', 'Ğ' => 'g',
                'ü' => 'u', 'Ü' => 'u', 'ö' => 'o', 'Ö' => 'o', 'ç' => 'c', 'Ç' => 'c', ' ' => '-'];

        return trim(strtolower(strtr($value, $map)), '-');
    }
}
