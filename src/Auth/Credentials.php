<?php

declare(strict_types=1);

namespace Todo\Auth;

use Rocket\Validation\Rules\Email;
use Rocket\Validation\Rules\Length;

final readonly class Credentials
{
    public function __construct(
        #[Email]
        public string $email,
        #[Length(min: 8), MaxBytes(72)]
        public string $password,
    ) {}
}
