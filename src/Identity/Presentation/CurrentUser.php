<?php

declare(strict_types=1);

namespace App\Identity\Presentation;

use LogicException;
use Rocket\Container\Lifetime;
use Rocket\Container\Service;

#[Service(Lifetime::Scoped)]
final class CurrentUser
{
    private ?int $id = null;

    public function signIn(int $id): void
    {
        $this->id = $id;
    }

    public function id(): int
    {
        return $this->id ?? throw new LogicException('No user: is the route missing #[Authorize]?');
    }
}
