<?php

namespace App\Enums;

enum UserRole: string
{
    // Core roles
    case OWNER = 'owner';          // Barbershop owner
    case CLIENT = 'client';        // End customer/client
    case ADMIN = 'admin';          // Platform administrator

    // Optional management / staff roles
    case MANAGER = 'manager';      // Barbershop manager
    case BARBER = 'barber';        // Individual barber / staff
    case RECEPTIONIST = 'receptionist'; // Front-desk / booking staff

    // System roles for internal operations
    case SUPER_ADMIN = 'super_admin'; // Full platform access, restricted
    case SUPPORT = 'support';         // Customer support team
    case MARKETING = 'marketing';     // Marketing / analytics access

    /** Return all enum values */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** Human-readable label */
    public function label(): string
    {
        return match($this) {
            self::OWNER => 'Owner',
            self::CLIENT => 'Client',
            self::ADMIN => 'Admin',
            self::MANAGER => 'Manager',
            self::BARBER => 'Barber',
            self::RECEPTIONIST => 'Receptionist',
            self::SUPER_ADMIN => 'Super Admin',
            self::SUPPORT => 'Support',
            self::MARKETING => 'Marketing',
        };
    }
}
