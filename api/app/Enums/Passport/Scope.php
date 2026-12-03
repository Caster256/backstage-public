<?php

namespace App\Enums\Passport;

use Illuminate\Support\Collection;

enum Scope: string
{
    case MFA = 'mfa';
    case ALL = 'all';

    /**
     * Get scope description.
     *
     * @return string
     */
    public function description(): string
    {
        return match ($this) {
            static::MFA => 'mfa token',
            static::ALL => 'all token',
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
                $case->value => $case->description(),
            ];
        });
    }
}
