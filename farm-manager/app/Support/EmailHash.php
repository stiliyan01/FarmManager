<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Имейлите се пазят криптирани (encrypted cast), а криптирането на Laravel
 * дава различен резултат при всяко записване. За да можем да търсим по имейл
 * (вход, покани, уникалност), до всеки криптиран имейл пазим и HMAC хеш,
 * изчислен с APP_KEY. Хешът не може да се върне обратно до имейла.
 */
class EmailHash
{
    public static function make(?string $email): ?string
    {
        if ($email === null || $email === '') {
            return null;
        }

        return hash_hmac('sha256', Str::lower(trim($email)), config('app.key'));
    }
}
