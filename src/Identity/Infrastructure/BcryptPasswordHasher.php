<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure;

use App\Identity\Domain\PasswordHasher;
use Rocket\Container\Bind;
use Rocket\Container\Service;

#[Service]
#[Bind(PasswordHasher::class)]
final class BcryptPasswordHasher implements PasswordHasher
{
    private const string UNKNOWN_ACCOUNT_HASH = '$2y$12$r/lH7SyE/noNyeeqCDUQBOBnc0HIs8nbHDPMEDsR9Iy4SG.mFoZzC';

    public function hash(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public function verify(string $password, ?string $hash): bool
    {
        return password_verify($password, $hash ?? self::UNKNOWN_ACCOUNT_HASH) && $hash !== null;
    }
}
