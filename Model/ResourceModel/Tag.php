<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Tag extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('magekraft_product_tag', 'tag_id');
    }
}
