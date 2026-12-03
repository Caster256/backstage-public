<?php

namespace App\Enums\Locale;

use Illuminate\Support\Collection;

enum Code: string
{
    case EN = 'en';
    case ZH_HANT = 'zh_Hant';

    /**
     * 語系
     *
     * @return \Illuminate\Support\Collection
     */
    public static function locales(): Collection
    {
        return collect(self::cases())
            ->map(fn ($item) => $item->value);
    }
}
