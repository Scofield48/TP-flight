<?php

declare(strict_types=1);

namespace App\Core;

final class VehicleImages
{
    private const HERO = 'https://images.unsplash.com/photo-1503376780353-7e6692767b70';

    private const DEMO_BY_CATEGORY = [
        'Citadine' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2',
        'Berline' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7',
        'SUV' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf',
        '4x4' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c',
        'Minibus' => 'https://images.unsplash.com/photo-1504215680853-026ed2a45def',
    ];

    public static function forProduct(array $product): array
    {
        $isDemo = empty($product['photo']);
        $category = trim((string) ($product['category_name'] ?? ''));
        $source = $isDemo
            ? (self::DEMO_BY_CATEGORY[$category] ?? self::DEMO_BY_CATEGORY['Berline'])
            : (string) $product['photo'];
        $name = trim((string) ($product['brand'] ?? '') . ' ' . (string) ($product['model'] ?? ''));

        return [
            'src' => $source,
            'srcset' => $isDemo ? self::srcset($source, [480, 800, 1200, 1600]) : '',
            'is_demo' => $isDemo,
            'alt' => $isDemo
                ? 'Photo d’illustration d’un véhicule de catégorie ' . ($category !== '' ? $category : 'automobile')
                : 'Photo du véhicule ' . $name,
        ];
    }

    public static function hero(): string
    {
        return self::url(self::HERO, 1920);
    }

    public static function heroSrcset(): string
    {
        return self::srcset(self::HERO, [960, 1440, 1920]);
    }

    public static function promo(): string
    {
        return self::url(self::DEMO_BY_CATEGORY['Berline'], 1200);
    }

    public static function fallback(): string
    {
        return '/img/car-placeholder.svg';
    }

    public static function forPage(string $path): ?array
    {
        if ($path === '/') {
            return null;
        }

        $visuals = [
            '/login' => [self::HERO, 'Votre espace, avec une longueur d’avance.', 'Voiture premium de démonstration'],
            '/register' => [self::HERO, 'Bienvenue dans l’univers RMC.', 'Voiture premium de démonstration'],
            '/forgot-password' => [self::HERO, 'Retrouvez la route en toute simplicité.', 'Voiture premium de démonstration'],
            '/reset-password' => [self::HERO, 'Un accès sécurisé à votre espace.', 'Voiture premium de démonstration'],
            '/customers' => [self::DEMO_BY_CATEGORY['Citadine'], 'Chaque trajet commence par le bon accueil.', 'Citadine de démonstration'],
            '/categories' => [self::DEMO_BY_CATEGORY['Minibus'], 'Une flotte pensée pour chaque besoin.', 'Véhicule familial de démonstration'],
            '/products' => [self::DEMO_BY_CATEGORY['SUV'], 'Trouvez le véhicule de votre prochain départ.', 'SUV de démonstration'],
            '/reservations' => [self::DEMO_BY_CATEGORY['Berline'], 'Chaque départ, parfaitement organisé.', 'Berline de démonstration'],
            '/payments' => [self::DEMO_BY_CATEGORY['Berline'], 'Un suivi clair, à chaque étape.', 'Berline de démonstration'],
            '/dashboard' => [self::HERO, 'Votre activité en mouvement.', 'Voiture premium de démonstration'],
            '/profile' => [self::DEMO_BY_CATEGORY['4x4'], 'Votre espace personnel RMC.', 'Véhicule de démonstration'],
            '/users' => [self::DEMO_BY_CATEGORY['4x4'], 'Une équipe, une expérience d’exception.', 'Véhicule de démonstration'],
            '/trash' => [self::DEMO_BY_CATEGORY['Citadine'], 'Vos données restent à portée de main.', 'Citadine de démonstration'],
            '/audit-logs' => [self::DEMO_BY_CATEGORY['Berline'], 'La maîtrise de chaque opération.', 'Berline de démonstration'],
        ];

        foreach ($visuals as $prefix => [$source, $headline, $description]) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                return [
                    'src' => self::url($source, 1600),
                    'srcset' => self::srcset($source, [640, 960, 1280, 1600]),
                    'headline' => $headline,
                    'alt' => 'Photo de ' . $description . ' pour Rent My Car',
                ];
            }
        }

        return [
            'src' => self::hero(),
            'srcset' => self::heroSrcset(),
            'headline' => 'L’expérience RMC, pensée pour chaque trajet.',
            'alt' => 'Voiture de démonstration dans un décor automobile haut de gamme',
        ];
    }

    private static function srcset(string $source, array $widths): string
    {
        return implode(', ', array_map(
            static fn (int $width): string => self::url($source, $width) . ' ' . $width . 'w',
            $widths
        ));
    }

    private static function url(string $source, int $width): string
    {
        return $source . '?auto=format&fit=crop&w=' . $width . '&q=80';
    }
}
