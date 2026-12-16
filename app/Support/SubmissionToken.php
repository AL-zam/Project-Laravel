<?php

namespace App\Support;

use Illuminate\Support\Str;

class SubmissionToken
{
    private const SESSION_KEY = 'sipib.submission_tokens';

    public static function issue(string $scope): string
    {
        $token = Str::random(40);
        $tokens = session()->get(self::SESSION_KEY, []);
        $scopeTokens = array_slice($tokens[$scope] ?? [], -19);
        $scopeTokens[] = $token;
        $tokens[$scope] = $scopeTokens;

        session()->put(self::SESSION_KEY, $tokens);

        return $token;
    }

    public static function consume(string $scope, ?string $token): bool
    {
        if ($token === null || $token === '') {
            return true;
        }

        $tokens = session()->get(self::SESSION_KEY, []);
        $scopeTokens = $tokens[$scope] ?? [];
        $index = array_search($token, $scopeTokens, true);

        if ($index === false) {
            return false;
        }

        unset($scopeTokens[$index]);
        $tokens[$scope] = array_values($scopeTokens);
        session()->put(self::SESSION_KEY, $tokens);

        return true;
    }
}