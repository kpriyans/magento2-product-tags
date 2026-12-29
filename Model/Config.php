<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_ENABLED = 'magekraft_producttags/general/enabled';
    private const XML_MAX_TAGS = 'magekraft_producttags/general/max_tags_per_product';
    private const XML_MAX_LENGTH = 'magekraft_producttags/general/max_tag_length';

    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getMaxTagsPerProduct(?int $storeId = null): int
    {
        $value = (int)$this->scopeConfig->getValue(self::XML_MAX_TAGS, ScopeInterface::SCOPE_STORE, $storeId);
        return $value > 0 ? $value : 10;
    }

    public function getMaxTagLength(?int $storeId = null): int
    {
        $value = (int)$this->scopeConfig->getValue(self::XML_MAX_LENGTH, ScopeInterface::SCOPE_STORE, $storeId);
        return $value > 0 ? min($value, 64) : 32;
    }
}
