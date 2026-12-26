<?php

declare(strict_types=1);

namespace App\Todo\Domain;

/**
 * Lookups are always by owner, so one account can never reach another's todos.
 */
interface TodoRepository
{
    /**
     * @return list<Todo>
     */
    public function allOwnedBy(int $ownerId): array;

    /**
     * @throws TodoNotFound
     */
    public function getOwnedBy(int $ownerId, int $id): Todo;

    /**
     * Inserts a todo without an id, otherwise updates it.
     */
    public function save(Todo $todo): Todo;

    public function remove(Todo $todo): void;
}
