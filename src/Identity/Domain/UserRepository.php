<?php

declare(strict_types=1);

namespace App\Identity\Domain;

interface UserRepository
{
    public function findById(int $id): ?User;

    public function findByEmail(Email $email): ?User;

    /**
     * @throws EmailAlreadyRegistered
     */
    public function add(User $user): User;
}
