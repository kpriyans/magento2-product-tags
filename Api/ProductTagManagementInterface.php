<?php
declare(strict_types=1);

namespace Priyanshu\ProductTags\Api;

use Magento\Catalog\Model\ResourceModel\Product\Collection as ProductCollection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Priyanshu\ProductTags\Api\Data\TagInterface;

/**
 * Personal (per-customer) product tags. Every method is ownership-scoped:
 * a customer can only ever see or change their own tags.
 */
interface ProductTagManagementInterface
{
    /**
     * Create the tag if needed and assign it to the product.
     * Assigning the same tag twice is a no-op (idempotent).
     *
     * @throws LocalizedException|NoSuchEntityException
     */
    public function assignTag(int $customerId, int $productId, string $tagName): TagInterface;

    /** Remove one product from one of the customer's tags. */
    public function removeProduct(int $customerId, int $tagId, int $productId): void;

    /** Delete a tag and all of its product assignments (FK cascade). */
    public function deleteTag(int $customerId, int $tagId): void;

    /**
     * All tags of a customer with product counts.
     *
     * @return array<int, array{tag_id:int, name:string, product_count:int}>
     */
    public function getCustomerTagsWithCounts(int $customerId): array;

    /**
     * Tags this customer assigned to one product.
     *
     * @return TagInterface[]
     */
    public function getProductTags(int $customerId, int $productId): array;

    /**
     * Products under one of the customer's tags.
     *
     * @throws NoSuchEntityException when the tag does not belong to the customer
     */
    public function getTagProducts(int $customerId, int $tagId, int $storeId): ProductCollection;

    /** @throws NoSuchEntityException when the tag does not belong to the customer */
    public function getOwnedTag(int $customerId, int $tagId): TagInterface;
}
