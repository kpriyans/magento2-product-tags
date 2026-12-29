<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model\ResourceModel\Tag;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use MageKraft\ProductTags\Model\ResourceModel\Tag as TagResource;
use MageKraft\ProductTags\Model\Tag;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(Tag::class, TagResource::class);
    }
}
