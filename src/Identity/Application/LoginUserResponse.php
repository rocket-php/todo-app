<?php

declare(strict_types=1);

namespace App\Identity\Application;

final readonly class LoginUserResponse
{
    public function __construct(public string $token, public GetUserResponse $user) {}
}
