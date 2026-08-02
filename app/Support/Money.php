<?php

namespace App\Support;

class Money
{
    public static function egp(mixed $amount): string
    {
        return number_format((float) $amount, 2).' E.P';
    }
}
