<?php


namespace App\Modules\JobApplication\Domain\ValueObjects;

use InvalidArgumentException;

class AiScore
{
    private int $value;

    public function __construct(int $value)
    {
        if ($value < 0 || $value > 100) {
            throw new InvalidArgumentException("Score must be between 0 and 100");
        }
        $this->value = $value;
    }

    public function getValue(): int
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return (string)$this->value;
    }
}
