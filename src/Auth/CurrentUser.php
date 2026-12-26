<?php

declare(strict_types=1);

namespace Todo\Auth;

use LogicException;
use Rocket\Container\Lifetime;
use Rocket\Container\Service;

#[Service(Lifetime::Scoped)]
final class CurrentUser
{
    private ?User $user = null;

    public function signIn(User $user): void
    {
        $this->user = $user;
    }

    public function get(): User
    {
        return $this->user ?? throw new LogicException('No user: is the route missing #[Authorize]?');
    }
}
