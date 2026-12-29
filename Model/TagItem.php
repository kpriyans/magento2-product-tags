<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model;

use Magento\Framework\Model\AbstractModel;
use MageKraft\ProductTags\Model\ResourceModel\TagItem as TagItemResource;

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
