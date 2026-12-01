<?php

namespace App\Enums\Common;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

enum Gender: int
{
    case MALE = 0;
    case FEMALE = 1;
    case OTHER = 2;

    /**
     * 取得指定名稱
     *
     * @return string
     */
    public function name() : string
    {
        return match ($this) {
            static::MALE => '男性',
            static::FEMALE => '女性',
            static::OTHER => '其他',
        };
    }

    /**
     * 取得所有名稱
     *
     * @return \Illuminate\Support\Collection
     */
    public static function names() : Collection
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($case) => [
                $case->value => $case->name(),
            ]);
    }

    /**
     * 篩選用
     *
     * @param string $value
     *
     * @return \Illuminate\Support\Collection
     */
    public static function searchValue(string $value): Collection
    {
        return collect(self::cases())
            ->filter(fn($case) => Str::contains($case->name(), $value))
            ->pluck('value');
    }
}
