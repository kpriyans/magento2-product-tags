<?php
declare(strict_types=1);

namespace Priyanshu\ProductTags\Model\ResourceModel\Tag;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Priyanshu\ProductTags\Model\ResourceModel\Tag as TagResource;
use Priyanshu\ProductTags\Model\Tag;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(Tag::class, TagResource::class);
    }
}
