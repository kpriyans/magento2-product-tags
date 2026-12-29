<?php
declare(strict_types=1);

namespace Priyanshu\ProductTags\Model\ResourceModel\TagItem;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Priyanshu\ProductTags\Model\ResourceModel\TagItem as TagItemResource;
use Priyanshu\ProductTags\Model\TagItem;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(TagItem::class, TagItemResource::class);
    }
}
