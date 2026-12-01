<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Pending = 'Pending';
    case InProgress = 'In Progress';
    case Completed = 'Completed';

    /**
     * Get the human-readable label for the status.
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
