<?php

namespace App;

final class RentalFleet
{
    /**
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return [
            'daily' => 'Harian',
            'premium' => 'Premium',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function engineCapacities(): array
    {
        return [
            110 => '110 cc',
            125 => '125 cc',
            155 => '155 cc',
            160 => '160 cc',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function priceRanges(): array
    {
        return [
            'under-100000' => 'Di bawah Rp100.000',
            '100000-150000' => 'Rp100.000 - Rp150.000',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function sorts(): array
    {
        return [
            'name' => 'Nama A-Z',
            'price-asc' => 'Harga Terendah',
            'price-desc' => 'Harga Tertinggi',
        ];
    }

    /**
     * @return array{search: string, category: string, engineCc: string, priceRange: string, sort: string}
     */
    public static function filterDefaults(): array
    {
        return [
            'search' => '',
            'category' => '',
            'engineCc' => '',
            'priceRange' => '',
            'sort' => 'name',
        ];
    }

    /**
     * @return array<int, array{slug: string, name: string, category: string, transmission: string, engineCc: int, dailyRate: int, image: string, description: string, features: array<int, string>}>
     */
    public static function motorbikes(): array
    {
        return [
            [
                'slug' => 'honda-scoopy',
                'name' => 'Honda Scoopy',
                'category' => 'daily',
                'transmission' => 'Automatic',
                'engineCc' => 110,
                'dailyRate' => 85000,
                'image' => 'images/rentals/scoopy.webp',
                'description' => 'Lightweight, agile island cruising. Phone mount included.',
                'features' => ['Helm disiapkan', 'Phone mount', 'Servis rutin'],
            ],
            [
                'slug' => 'honda-vario-125',
                'name' => 'Honda Vario 125',
                'category' => 'daily',
                'transmission' => 'Automatic',
                'engineCc' => 125,
                'dailyRate' => 90000,
                'image' => 'images/rentals/vario.webp',
                'description' => 'Lightweight, agile island cruising. Phone mount included.',
                'features' => ['Helm disiapkan', 'Phone mount', 'Servis rutin'],
            ],
            [
                'slug' => 'yamaha-nmax',
                'name' => 'Yamaha NMAX',
                'category' => 'premium',
                'transmission' => 'Automatic',
                'engineCc' => 155,
                'dailyRate' => 150000,
                'image' => 'images/rentals/nmax.webp',
                'description' => 'Comfortable long-distance rides with extra storage space.',
                'features' => ['Helm disiapkan', 'Ruang penyimpanan luas', 'Servis rutin'],
            ],
            [
                'slug' => 'honda-pcx-160',
                'name' => 'Honda PCX 160',
                'category' => 'premium',
                'transmission' => 'Automatic',
                'engineCc' => 160,
                'dailyRate' => 150000,
                'image' => 'images/rentals/pcx-card.webp',
                'description' => 'Smooth and stable touring scooter for exploring beyond Kuta.',
                'features' => ['Helm disiapkan', 'Nyaman untuk perjalanan jauh', 'Servis rutin'],
            ],
        ];
    }

    /**
     * @return array{slug: string, name: string, category: string, transmission: string, engineCc: int, dailyRate: int, image: string, description: string, features: array<int, string>}|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::motorbikes() as $motorbike) {
            if ($motorbike['slug'] === $slug) {
                return $motorbike;
            }
        }

        return null;
    }

    /**
     * @return array<int, array{slug: string, name: string, category: string, transmission: string, engineCc: int, dailyRate: int, image: string, description: string, features: array<int, string>}>
     */
    public static function related(string $slug, int $limit = 3): array
    {
        $current = self::find($slug);

        if ($current === null) {
            return [];
        }

        return collect(self::motorbikes())
            ->reject(fn (array $motorbike): bool => $motorbike['slug'] === $slug)
            ->sortBy(fn (array $motorbike): int => $motorbike['category'] === $current['category'] ? 0 : 1)
            ->take($limit)
            ->values()
            ->all();
    }

    public static function categoryLabel(string $category): string
    {
        return self::categories()[$category] ?? $category;
    }
}
