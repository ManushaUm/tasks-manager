<?php

namespace App\Enums;

enum TaskPriority: string
{
    case High = 'High';
    case Medium = 'Medium';
    case Low = 'Low';

    /**
     * Get the human-readable label for the priority.
     */
    public function label(): string
    {
        return $this->value;
    }

    /**
     * Get all enum string values for validation and filters.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
