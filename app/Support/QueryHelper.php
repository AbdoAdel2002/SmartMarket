<?php

namespace App\Support;

class QueryHelper
{
    public static function escapeLike(string $value): string
    {
        return str_replace(
            ['\\', '%', '_'],
            ['\\\\', '\\%', '\\_'],
            $value
        );
    }

    public static function likeContains(string $value): string
    {
        return '%' . static::escapeLike($value) . '%';
    }

    public static function likeStartsWith(string $value): string
    {
        return static::escapeLike($value) . '%';
    }
}
