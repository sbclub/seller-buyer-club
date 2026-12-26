<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * 10–15 digits with an optional leading "+", and not a placeholder such as
 * 0000000000 or +91 0000000000. Used by every form that collects a phone number.
 */
class PhoneNumber implements ValidationRule
{
    /**
     * The same rule for the HTML pattern attribute, allowing spaces, dashes, dots and brackets.
     */
    public const HTML_PATTERN = '(?!.*(?:0[\s\-\(\)\.]*){10}$)\+?[\s\-\(\)\.]*(?:[0-9][\s\-\(\)\.]*){10,15}';

    public const HINT = '10 to 15 digits, optionally starting with + (e.g. 9876543210 or +919876543210).';

    public function __construct(private readonly string $label = 'phone number') {}

    public static function normalize(mixed $value): mixed
    {
        return is_string($value) ? preg_replace('/[\s\-().]/', '', $value) : $value;
    }

    public static function isPlaceholder(string $value): bool
    {
        return (bool) preg_match('/0{10}$/', $value);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $number = self::normalize((string) $value);

        if (! preg_match('/^\+?[0-9]{10,15}$/', $number)) {
            $fail("Enter a valid {$this->label}: ".self::HINT);

            return;
        }

        if (self::isPlaceholder($number)) {
            $fail("Enter a real {$this->label}. A number made of zeroes cannot be used.");
        }
    }
}
