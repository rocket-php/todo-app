<?php

declare(strict_types=1);

namespace Todo\Todos;

use DateTimeImmutable;
use Rocket\Validation\Field;
use Rocket\Validation\Rules\Length;
use Rocket\Validation\Rules\Pattern;

final readonly class NewTodo
{
    public function __construct(
        #[Length(max: 200), Pattern('/\S/', 'cannot be blank')]
        public string $title,
        #[Field('due_date')]
        public ?DateTimeImmutable $dueDate = null,
    ) {}
}
