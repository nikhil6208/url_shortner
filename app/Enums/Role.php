<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Member = 'member';

    /**
     * Human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::Member => 'Member',
        };
    }

    /**
     * Numeric weight; higher means more privileged.
     * Useful for "at least Admin" style checks.
     */
    public function level(): int
    {
        return match ($this) {
            self::SuperAdmin => 100,
            self::Admin => 50,
            self::Member => 10,
        };
    }

    /**
     * Roles considered administrative (Admin or higher).
     *
     * @return array<int, self>
     */
    public static function admins(): array
    {
        return [self::SuperAdmin, self::Admin];
    }

    /**
     * Flat list of values for validation rules, etc.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
