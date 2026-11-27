<?php

namespace App\Enums;

enum UserRole: string
{
    /**
     * Has access to all of management, including the products and the reports.
     */
    case Admin = 'admin';

    /**
     * Has access to the day-to-day parts of management, such as the inventory.
     */
    case Administrator = 'administrator';

    /**
     * Get the human readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Administrator => 'Beheerder',
        };
    }
}
