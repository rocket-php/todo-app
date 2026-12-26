<?php

declare(strict_types=1);

namespace App\Identity\Application;

use Rocket\Validation\Rules\Email;
use Rocket\Validation\Rules\Length;

final readonly class RegisterUserRequest
{
    public function __construct(
        #[Email]
        public string $email,
        #[Length(min: 8), MaxBytes(72)]
        public string $password,
    ) {}
}
