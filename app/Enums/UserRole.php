<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Defines user roles within the laboratory system.
 */
enum UserRole: string
{
    case Owner = 'owner';
    case Accountant = 'accountant';
    case Staff = 'staff';

    /**
     * Get the human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Owner',
            self::Accountant => 'Accountant',
            self::Staff => 'Staff',
        };
    }
}
