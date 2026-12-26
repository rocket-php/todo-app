<?php

declare(strict_types=1);

namespace App\Identity\Domain;

interface PasswordHasher
{
    public function hash(string $password): string;

    /**
     * A null hash (unknown account) must take as long to reject as a wrong password.
     */
    public function verify(string $password, ?string $hash): bool;
}
