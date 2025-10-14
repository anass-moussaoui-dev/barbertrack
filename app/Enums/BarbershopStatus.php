<?php

namespace App\Enums;

enum BarbershopStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING_APPROVAL = 'pending_approval';
    case TRIAL = 'trial';
    case EXPIRED = 'expired';
    case SUSPENDED = 'suspended';
    case DELETED = 'deleted';
    case TERMINATED = 'terminated';
    case BANNED = 'banned';
    case UNDER_REVIEW = 'under_review';
    case SETUP_INCOMPLETE = 'setup_incomplete';

    /** Return all values as array for factories or validation */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** Human-readable label */
    public function label(): string
    {
        return match($this) {
            self::ACTIVE => 'Active',
            self::INACTIVE => 'Inactive',
            self::PENDING_APPROVAL => 'Pending Approval',
            self::TRIAL => 'Trial',
            self::EXPIRED => 'Expired',
            self::SUSPENDED => 'Suspended',
            self::DELETED => 'Deleted',
            self::TERMINATED => 'Terminated',
            self::BANNED => 'Banned',
            self::UNDER_REVIEW => 'Under Review',
            self::SETUP_INCOMPLETE => 'Setup Incomplete',
        };
    }
}
