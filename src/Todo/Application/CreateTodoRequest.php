<?php

declare(strict_types=1);

namespace App\Todo\Application;

use App\Todo\Domain\TodoTitle;
use DateTimeImmutable;
use Rocket\Validation\Field;
use Rocket\Validation\Rules\Length;
use Rocket\Validation\Rules\Pattern;

final readonly class CreateTodoRequest
{
    public function __construct(
        #[Length(max: TodoTitle::MAX_LENGTH), Pattern('/\S/', 'cannot be blank')]
        public string $title,
        #[Field('due_date')]
        public ?DateTimeImmutable $dueDate = null,
    ) {}
}
