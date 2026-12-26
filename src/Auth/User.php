<?php

declare(strict_types=1);

namespace Todo\Auth;

final readonly class User
{
    public function __construct(public int $id, public string $email) {}
}
