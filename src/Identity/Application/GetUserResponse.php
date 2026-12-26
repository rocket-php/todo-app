<?php

declare(strict_types=1);

namespace App\Identity\Application;

use App\Identity\Domain\User;

final readonly class GetUserResponse
{
    public function __construct(public int $id, public string $email) {}

    public static function from(User $user): self
    {
        return new self((int) $user->id, $user->email->value);
    }
}
