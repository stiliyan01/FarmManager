<?php

namespace App\Support;

use Illuminate\Support\Str;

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
