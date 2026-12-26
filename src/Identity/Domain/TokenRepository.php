<?php

declare(strict_types=1);

namespace App\Identity\Domain;

use DateTimeImmutable;

interface TokenRepository
{
    public function add(string $tokenHash, int $userId, DateTimeImmutable $expiresAt): void;

    public function findUserId(string $tokenHash, DateTimeImmutable $now): ?int;

    public function remove(string $tokenHash): void;
}
