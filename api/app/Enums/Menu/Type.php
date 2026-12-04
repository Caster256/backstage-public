<?php

namespace App\Enums\Menu;

use Illuminate\Support\Collection;

enum Type: int
{
    case BACKSTAGE = 1;

    /**
     * Get menu name.
     *
     * @return string
     */
    public function name(): string
    {
        return match ($this) {
            static::BACKSTAGE => 'backstage',
        };
    }

    /**
     * Get menu names.
     *
     * @return Collection
     */
    public static function names(): Collection
    {
        return collect(self::cases())->mapWithKeys(function ($case) {
            return [
                $case->value => $case->name(),
            ];
        });
    }
}
