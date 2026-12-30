<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model\Tag;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Moderation status of a customer tag (Magento 1 style: new tags are
 * pending until an admin approves them in Catalog > Pending Tags).
 * Tags are private to their owner, so status never hides a tag from
 * the customer who created it; it is an admin moderation flag.
 */
class Status implements OptionSourceInterface
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';

    public function toOptionArray(): array
    {
        return [
            ['value' => self::PENDING, 'label' => __('Pending')],
            ['value' => self::APPROVED, 'label' => __('Approved')],
            ['value' => self::REJECTED, 'label' => __('Rejected')],
        ];
    }

    public static function isValid(string $status): bool
    {
        return in_array($status, [self::PENDING, self::APPROVED, self::REJECTED], true);
    }
}
