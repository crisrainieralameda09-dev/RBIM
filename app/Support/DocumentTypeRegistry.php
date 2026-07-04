<?php

namespace App\Support;

class DocumentTypeRegistry
{
    public static function all(): array
    {
        return config('documents.types', []);
    }

    public static function names(): array
    {
        return array_keys(self::all());
    }

    public static function slug(string $type): string
    {
        return self::all()[$type]['slug'] ?? '';
    }

    public static function fromSlug(string $slug): ?string
    {
        foreach (self::all() as $name => $meta) {
            if ($meta['slug'] === $slug) {
                return $name;
            }
        }

        return null;
    }

    public static function cardLabel(string $type): string
    {
        return self::all()[$type]['card_label'] ?? $type;
    }

    public static function meta(string $type): array
    {
        return self::all()[$type] ?? [];
    }

    public static function isValid(string $type): bool
    {
        return isset(self::all()[$type]);
    }

    public static function isValidSlug(string $slug): bool
    {
        return self::fromSlug($slug) !== null;
    }
}
