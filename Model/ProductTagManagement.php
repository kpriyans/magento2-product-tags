<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Model;

use InvalidArgumentException;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\Collection as ProductCollection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use MageKraft\ProductTags\Api\Data\TagInterface;
use MageKraft\ProductTags\Api\ProductTagManagementInterface;
use MageKraft\ProductTags\Model\ResourceModel\Tag\CollectionFactory as TagCollectionFactory;
use MageKraft\ProductTags\Model\Tag\Status;

class ProductTagManagement implements ProductTagManagementInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly TagNormalizer $normalizer,
        private readonly TagFactory $tagFactory,
        private readonly TagItemFactory $tagItemFactory,
        private readonly TagCollectionFactory $tagCollectionFactory,
        private readonly ProductCollectionFactory $productCollectionFactory,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly ResourceConnection $resourceConnection
    ) {
    }

    public function assignTag(int $customerId, int $productId, string $tagName): TagInterface
    {
        if (!$this->config->isEnabled()) {
            throw new LocalizedException(__('Product tags are currently disabled.'));
        }
        // Throws NoSuchEntityException for a missing product.
        $this->productRepository->getById($productId);

        try {
            $displayName = $this->normalizer->normalizeDisplayName(
                $tagName,
                $this->config->getMaxTagLength()
            );
        } catch (InvalidArgumentException $exception) {
            throw new LocalizedException(__($exception->getMessage()));
        }
        $normalized = $this->normalizer->normalizedKey($displayName);

        $tag = $this->findTag($customerId, $normalized);
        if ($tag !== null && $this->isAssigned((int)$tag->getTagId(), $productId)) {
            return $tag; // Idempotent: already assigned.
        }

        if ($this->countProductTags($customerId, $productId) >= $this->config->getMaxTagsPerProduct()) {
            throw new LocalizedException(
                __('You can add at most %1 tags to one product.', $this->config->getMaxTagsPerProduct())
            );
        }

        if ($tag === null) {
            $tag = $this->tagFactory->create();
            $tag->setCustomerId($customerId)
                ->setName($displayName)
                ->setNormalizedName($normalized)
                ->setStatus(Status::PENDING);
            $tag->save();
        }

        $item = $this->tagItemFactory->create();
        $item->setData(TagItem::TAG_ID, (int)$tag->getTagId())
            ->setData(TagItem::PRODUCT_ID, $productId);
        $item->save();

        return $tag;
    }

    public function removeProduct(int $customerId, int $tagId, int $productId): void
    {
        $this->getOwnedTag($customerId, $tagId);
        $connection = $this->resourceConnection->getConnection();
        $connection->delete(
            $this->resourceConnection->getTableName('magekraft_product_tag_item'),
            ['tag_id = ?' => $tagId, 'product_id = ?' => $productId]
        );
    }

    public function deleteTag(int $customerId, int $tagId): void
    {
        $tag = $this->getOwnedTag($customerId, $tagId);
        // Assignments are removed by the FK ON DELETE CASCADE.
        $tag->delete();
    }

    public function getCustomerTagsWithCounts(int $customerId): array
    {
        $connection = $this->resourceConnection->getConnection();
        $select = $connection->select()
            ->from(
                ['tag' => $this->resourceConnection->getTableName('magekraft_product_tag')],
                ['tag_id', 'name']
            )
            ->joinLeft(
                ['item' => $this->resourceConnection->getTableName('magekraft_product_tag_item')],
                'item.tag_id = tag.tag_id',
                ['product_count' => new \Zend_Db_Expr('COUNT(item.item_id)')]
            )
            ->where('tag.customer_id = ?', $customerId)
            ->group(['tag.tag_id', 'tag.name'])
            ->order('tag.name ASC');

        $result = [];
        foreach ($connection->fetchAll($select) as $row) {
            $result[] = [
                'tag_id' => (int)$row['tag_id'],
                'name' => (string)$row['name'],
                'product_count' => (int)$row['product_count'],
            ];
        }
        return $result;
    }

    public function getProductTags(int $customerId, int $productId): array
    {
        $collection = $this->tagCollectionFactory->create();
        $collection->addFieldToFilter('main_table.customer_id', $customerId)
            ->getSelect()
            ->join(
                ['item' => $this->resourceConnection->getTableName('magekraft_product_tag_item')],
                'item.tag_id = main_table.tag_id AND item.product_id = ' . (int)$productId,
                []
            )
            ->order('main_table.name ASC');

        return array_values($collection->getItems());
    }

    public function getTagProducts(int $customerId, int $tagId, int $storeId): ProductCollection
    {
        $this->getOwnedTag($customerId, $tagId);

        $collection = $this->productCollectionFactory->create();
        $collection->setStoreId($storeId)
            ->addStoreFilter($storeId)
            ->addAttributeToSelect(['name', 'price', 'special_price', 'small_image', 'image', 'url_key'])
            ->addAttributeToFilter('status', \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED)
            ->setVisibility([
                Visibility::VISIBILITY_IN_CATALOG,
                Visibility::VISIBILITY_IN_SEARCH,
                Visibility::VISIBILITY_BOTH,
            ]);
        $collection->getSelect()->join(
            ['tag_item' => $this->resourceConnection->getTableName('magekraft_product_tag_item')],
            'tag_item.product_id = e.entity_id AND tag_item.tag_id = ' . (int)$tagId,
            []
        )->order('tag_item.created_at DESC');

        return $collection;
    }

    public function getOwnedTag(int $customerId, int $tagId): TagInterface
    {
        $tag = $this->tagFactory->create()->load($tagId);
        if (!$tag->getTagId() || $tag->getCustomerId() !== $customerId) {
            // Same error for missing and for someone else's tag: no ID probing.
            throw new NoSuchEntityException(__('This tag does not exist.'));
        }
        return $tag;
    }

    private function findTag(int $customerId, string $normalizedName): ?TagInterface
    {
        $collection = $this->tagCollectionFactory->create();
        $collection->addFieldToFilter('customer_id', $customerId)
            ->addFieldToFilter('normalized_name', $normalizedName)
            ->setPageSize(1);
        $tag = $collection->getFirstItem();
        return $tag->getTagId() ? $tag : null;
    }

    private function isAssigned(int $tagId, int $productId): bool
    {
        $connection = $this->resourceConnection->getConnection();
        $select = $connection->select()
            ->from($this->resourceConnection->getTableName('magekraft_product_tag_item'), ['item_id'])
            ->where('tag_id = ?', $tagId)
            ->where('product_id = ?', $productId)
            ->limit(1);
        return (bool)$connection->fetchOne($select);
    }

    private function countProductTags(int $customerId, int $productId): int
    {
        $connection = $this->resourceConnection->getConnection();
        $select = $connection->select()
            ->from(
                ['item' => $this->resourceConnection->getTableName('magekraft_product_tag_item')],
                [new \Zend_Db_Expr('COUNT(*)')]
            )
            ->join(
                ['tag' => $this->resourceConnection->getTableName('magekraft_product_tag')],
                'tag.tag_id = item.tag_id',
                []
            )
            ->where('tag.customer_id = ?', $customerId)
            ->where('item.product_id = ?', $productId);
        return (int)$connection->fetchOne($select);
    }
}
