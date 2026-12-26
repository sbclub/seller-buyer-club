<?php

namespace App\Http\Requests\Concerns;

use App\Rules\PhoneNumber;

trait NormalizesPhones
{
    protected function normalizePhones(string ...$fields): void
    {
        $values = [];

        foreach ($fields as $field) {
            if ($this->has($field)) {
                $values[$field] = PhoneNumber::normalize($this->input($field));
            }
        }

        $this->merge($values);
    }
}
