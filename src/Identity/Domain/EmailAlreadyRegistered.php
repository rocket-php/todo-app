<?php

declare(strict_types=1);

namespace App\Identity\Domain;

use DomainException;

final class EmailAlreadyRegistered extends DomainException {}
