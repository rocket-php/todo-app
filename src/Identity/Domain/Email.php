<?php

declare(strict_types=1);

namespace App\Identity\Domain;

use DomainException;

final readonly class Email
{
    public string $value;

    public function __construct(string $value)
    {
        $value = mb_strtolower($value);

        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new DomainException('Invalid email address.');
        }

        $this->value = $value;
    }
}
