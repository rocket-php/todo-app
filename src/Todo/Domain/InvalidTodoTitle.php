<?php

declare(strict_types=1);

namespace App\Todo\Domain;

use DomainException;

final class InvalidTodoTitle extends DomainException {}
