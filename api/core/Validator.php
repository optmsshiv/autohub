<?php
declare(strict_types=1);

final class Validator
{
    public static function requiredString(array $input, string $key, int $maxLength = 255): ?string
    {
        $value = $input[$key] ?? null;
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);
        return $value !== '' && mb_strlen($value) <= $maxLength ? $value : null;
    }

    public static function positiveNumber(array $input, string $key): ?float
    {
        $value = $input[$key] ?? null;
        if (!is_numeric($value)) {
            return null;
        }

        $number = (float) $value;
        return is_finite($number) && $number >= 0 ? $number : null;
    }
}
