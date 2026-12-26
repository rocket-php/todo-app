<?php

declare(strict_types=1);

namespace App\Identity\Domain;

use DomainException;

final class InvalidCredentials extends DomainException
{
    public function __construct()
    {
        parent::__construct('Wrong email or password.');
    }
}
