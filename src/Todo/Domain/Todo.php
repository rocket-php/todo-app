<?php

declare(strict_types=1);

namespace App\Todo\Domain;

use DateTimeImmutable;

final class Todo
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $ownerId,
        private TodoTitle $title,
        public readonly ?DateTimeImmutable $dueDate = null,
        private bool $done = false,
    ) {}

    public function title(): TodoTitle
    {
        return $this->title;
    }

    public function isDone(): bool
    {
        return $this->done;
    }

    public function rename(TodoTitle $title): void
    {
        $this->title = $title;
    }

    public function complete(): void
    {
        $this->done = true;
    }

    public function reopen(): void
    {
        $this->done = false;
    }
}
