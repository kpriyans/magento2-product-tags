<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\ViewModel;

use Magento\Catalog\Model\Product;
use Magento\Customer\Model\Session;
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use MageKraft\ProductTags\Api\Data\TagInterface;
use MageKraft\ProductTags\Api\ProductTagManagementInterface;
use MageKraft\ProductTags\Model\Config;

class ProductTagForm implements ArgumentInterface
{
    public function __construct(
        private readonly Registry $registry,
        private readonly Session $customerSession,
        private readonly ProductTagManagementInterface $tagManagement,
        private readonly Config $config,
        private readonly FormKey $formKey
    ) {
    }

    public function isEnabled(): bool
    {
        return $this->config->isEnabled();
    }

    public function isLoggedIn(): bool
    {
        return $this->customerSession->isLoggedIn();
    }

    public function getProduct(): ?Product
    {
        $product = $this->registry->registry('current_product');
        return $product instanceof Product ? $product : null;
    }

    /** @return TagInterface[] Tags already on this product (this customer only). */
    public function getAssignedTags(): array
    {
        $product = $this->getProduct();
        if (!$this->isLoggedIn() || $product === null) {
            return [];
        }
        return $this->tagManagement->getProductTags(
            (int)$this->customerSession->getCustomerId(),
            (int)$product->getId()
        );
    }

    /** @return string[] Existing tag names, offered as autocomplete suggestions. */
    public function getExistingTagNames(): array
    {
        if (!$this->isLoggedIn()) {
            return [];
        }
        $tags = $this->tagManagement->getCustomerTagsWithCounts(
            (int)$this->customerSession->getCustomerId()
        );
        return array_column($tags, 'name');
    }

    public function getMaxTagLength(): int
    {
        return $this->config->getMaxTagLength();
    }

    public function getFormKey(): string
    {
        return $this->formKey->getFormKey();
    }
}
