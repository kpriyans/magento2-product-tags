<?php
declare(strict_types=1);

namespace Priyanshu\ProductTags\Model;

use Magento\Framework\Model\AbstractModel;
use Priyanshu\ProductTags\Model\ResourceModel\TagItem as TagItemResource;

class TagItem extends AbstractModel
{
    public const ITEM_ID = 'item_id';
    public const TAG_ID = 'tag_id';
    public const PRODUCT_ID = 'product_id';

    protected function _construct(): void
    {
        $this->_init(TagItemResource::class);
    }
}
