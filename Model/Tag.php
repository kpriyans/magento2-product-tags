<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model;

use Magento\Framework\Model\AbstractModel;
use MageKraft\ProductTags\Api\Data\TagInterface;
use MageKraft\ProductTags\Model\ResourceModel\Tag as TagResource;

class Tag extends AbstractModel implements TagInterface
{
    protected function _construct(): void
    {
        $this->_init(TagResource::class);
    }

    public function getTagId(): ?int
    {
        $value = $this->getData(self::TAG_ID);
        return $value === null ? null : (int)$value;
    }

    public function setTagId(int $tagId): TagInterface
    {
        return $this->setData(self::TAG_ID, $tagId);
    }

    public function getCustomerId(): ?int
    {
        $value = $this->getData(self::CUSTOMER_ID);
        return $value === null ? null : (int)$value;
    }

    public function setCustomerId(int $customerId): TagInterface
    {
        return $this->setData(self::CUSTOMER_ID, $customerId);
    }

    public function getName(): ?string
    {
        $value = $this->getData(self::NAME);
        return $value === null ? null : (string)$value;
    }

    public function setName(string $name): TagInterface
    {
        return $this->setData(self::NAME, $name);
    }

    public function getNormalizedName(): ?string
    {
        $value = $this->getData(self::NORMALIZED_NAME);
        return $value === null ? null : (string)$value;
    }

    public function setNormalizedName(string $normalizedName): TagInterface
    {
        return $this->setData(self::NORMALIZED_NAME, $normalizedName);
    }

    public function getStatus(): ?string
    {
        $value = $this->getData(self::STATUS);
        return $value === null ? null : (string)$value;
    }

    public function setStatus(string $status): TagInterface
    {
        return $this->setData(self::STATUS, $status);
    }
}
