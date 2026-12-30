<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model\ResourceModel\Tag\Grid;

use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;
use MageKraft\ProductTags\Model\ResourceModel\Tag as TagResource;
use MageKraft\ProductTags\Model\Tag;

/**
 * Admin grid collection: tags joined with their customer and a
 * product count, for Catalog > Manage Tags / Pending Tags.
 */
class Collection extends SearchResult
{
    protected function _construct(): void
    {
        $this->_init(Tag::class, TagResource::class);
    }

    protected function _initSelect(): void
    {
        parent::_initSelect();
        $customerTable = $this->getTable('customer_entity');
        $itemTable = $this->getTable('magekraft_product_tag_item');
        $this->getSelect()
            ->joinLeft(
                ['customer' => $customerTable],
                'customer.entity_id = main_table.customer_id',
                [
                    'customer_email' => 'customer.email',
                    'customer_name' => new \Zend_Db_Expr(
                        "TRIM(CONCAT(COALESCE(customer.firstname, ''), ' ', COALESCE(customer.lastname, '')))"
                    ),
                ]
            )
            ->joinLeft(
                ['tag_item' => $itemTable],
                'tag_item.tag_id = main_table.tag_id',
                ['product_count' => new \Zend_Db_Expr('COUNT(DISTINCT tag_item.item_id)')]
            )
            ->group('main_table.tag_id');

        $this->addFilterToMap('tag_id', 'main_table.tag_id');
        $this->addFilterToMap('name', 'main_table.name');
        $this->addFilterToMap('status', 'main_table.status');
        $this->addFilterToMap('created_at', 'main_table.created_at');
        $this->addFilterToMap('customer_id', 'main_table.customer_id');
        $this->addFilterToMap('customer_email', 'customer.email');
        $this->addFilterToMap(
            'customer_name',
            new \Zend_Db_Expr(
                "TRIM(CONCAT(COALESCE(customer.firstname, ''), ' ', COALESCE(customer.lastname, '')))"
            )
        );
    }
}
