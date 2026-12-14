<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Defines delivery statuses for bulk customer message campaigns.
 */
enum CampaignStatus: string
{
    case Draft = 'draft';
    case Sending = 'sending';
    case Sent = 'sent';
    case Failed = 'failed';

    /**
     * Get the human-readable label for the campaign status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Sending => 'Sending',
            self::Sent => 'Sent',
            self::Failed => 'Failed',
        };
    }
}
