<?php

declare(strict_types=1);

namespace App\Identity\Domain;

final readonly class User
{
    public function __construct(
        public ?int $id,
        public Email $email,
        public string $passwordHash,
    ) {}
}
