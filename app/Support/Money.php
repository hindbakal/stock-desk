<?php

namespace App\Support;

use Illuminate\Support\Facades\App;

/** Canadian dollar amounts written the way each language expects. */
final class Money
{
    public static function cad(float|string|null $amount): string
    {
        $amount = (float) $amount;

        return App::getLocale() === 'fr'
            ? number_format($amount, 2, ',', "\u{202F}").' $'
            : '$'.number_format($amount, 2, '.', ',');
    }
}
