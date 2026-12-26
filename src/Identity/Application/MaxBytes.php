<?php

declare(strict_types=1);

namespace App\Identity\Application;

use Attribute;
use Rocket\Validation\Rule;

/**
 * bcrypt silently ignores everything past 72 bytes, so longer passwords are refused.
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final readonly class MaxBytes implements Rule
{
    public function __construct(private int $max) {}

    public function check(mixed $value): ?string
    {
        return is_string($value) && strlen($value) <= $this->max ? null : "must be at most {$this->max} bytes";
    }
}
