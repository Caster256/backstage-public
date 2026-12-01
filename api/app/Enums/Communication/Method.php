<?php

namespace App\Enums\Communication;

use Illuminate\Support\Collection;

enum Method: int
{
    case EMAIL = 0;
    case CELL_PHONE = 1;
    case OFFICE_PHONE = 2;
    case HOME_PHONE = 3;
    case FAX = 4;

    /**
     * 取得指定名稱
     *
     * @return string
     */
    public function name(): string
    {
        return match ($this) {
            self::EMAIL => 'email',
            self::CELL_PHONE => 'cell_phone',
            self::OFFICE_PHONE => 'office_phone',
            self::HOME_PHONE => 'home_phone',
            self::FAX => 'fax',
        };
    }

    /**
     * 取得所有名稱
     *
     * @return \Illuminate\Support\Collection
     */
    public static function names(): Collection
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($case) => [
                $case->value => $case->name(),
            ]);
    }
}
