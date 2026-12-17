<?php

namespace App\Support;

use Illuminate\Support\Collection;

class CatalogueAssignment
{
    public static function kind(?string $name): string
    {
        $name = strtolower(trim((string) $name));
        if (str_contains($name, 'car access')) {
            return 'car';
        }
        if (str_contains($name, 'bike access')) {
            return 'bike';
        }

        return 'other';
    }

    public static function isCarRange(?string $name): bool
    {
        return in_array(strtolower(trim((string) $name)), ['interior', 'exterior'], true);
    }

    public static function showInMenu(?string $categoryName, ?string $subcategoryName): bool
    {
        $kind = self::kind($categoryName);
        if ($kind === 'bike') {
            return false;
        }
        if ($kind === 'car') {
            return self::isCarRange($subcategoryName);
        }

        return true;
    }

    public static function visibleSubcategories(object $category): Collection
    {
        $subcategories = $category->subcategories ?? collect();

        return collect($subcategories)
            ->filter(fn ($subcategory) => self::showInMenu($category->name ?? '', $subcategory->name ?? ''))
            ->values();
    }
}
