<?php

declare(strict_types=1);

namespace App\Todo\Domain;

use DomainException;

final class TodoNotFound extends DomainException
{
    public function __construct()
    {
        parent::__construct('Todo not found.');
    }
}
