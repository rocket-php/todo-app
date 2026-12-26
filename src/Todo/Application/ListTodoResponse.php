<?php

declare(strict_types=1);

namespace App\Todo\Application;

use App\Todo\Domain\Todo;
use JsonSerializable;

final readonly class ListTodoResponse implements JsonSerializable
{
    /**
     * @param list<Todo> $todos
     */
    public function __construct(private array $todos) {}

    /**
     * @return list<array{id: int, title: string, dueDate: ?string, done: bool}>
     */
    public function jsonSerialize(): array
    {
        return array_map(static fn(Todo $todo): array => [
            'id' => (int) $todo->id,
            'title' => $todo->title()->value,
            'dueDate' => $todo->dueDate?->format('Y-m-d'),
            'done' => $todo->isDone(),
        ], $this->todos);
    }
}
