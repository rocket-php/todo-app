<?php

declare(strict_types=1);

namespace App\Todo\Application;

use App\Todo\Domain\Todo;

final readonly class UpdateTodoResponse
{
    public function __construct(
        public int $id,
        public string $title,
        public ?string $dueDate,
        public bool $done,
    ) {}

    public static function from(Todo $todo): self
    {
        return new self(
            (int) $todo->id,
            $todo->title()->value,
            $todo->dueDate?->format('Y-m-d'),
            $todo->isDone(),
        );
    }
}
