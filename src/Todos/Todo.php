<?php

declare(strict_types=1);

namespace Todo\Todos;

final readonly class Todo
{
    public function __construct(
        public int $id,
        public string $title,
        public ?string $dueDate,
        public bool $done,
    ) {}
}
