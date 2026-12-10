<?php

namespace App\Enums;

/** レシピのジャンル。値(表示名)は DB と公開 API にそのまま入る。 */
enum Genre: string
{
    case Japanese = '和食';
    case Western = '洋食';
    case Chinese = '中華';

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
