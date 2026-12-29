<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\ViewModel;

use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product\Collection as ProductCollection;
use Magento\Customer\Model\Session;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;
use MageKraft\ProductTags\Api\Data\TagInterface;
use MageKraft\ProductTags\Api\ProductTagManagementInterface;

class TagProducts implements ArgumentInterface
{
    public function __construct(
        private readonly Session $customerSession,
        private readonly RequestInterface $request,
        private readonly ProductTagManagementInterface $tagManagement,
        private readonly StoreManagerInterface $storeManager,
        private readonly ImageHelper $imageHelper,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly FormKey $formKey
    ) {
    }

    public function getTag(): ?TagInterface
    {
        if (!$this->customerSession->isLoggedIn()) {
            return null;
        }
        try {
            return $this->tagManagement->getOwnedTag(
                (int)$this->customerSession->getCustomerId(),
                (int)$this->request->getParam('id')
            );
        } catch (\Magento\Framework\Exception\NoSuchEntityException) {
            return null;
        }
    }

    public function getProducts(): ?ProductCollection
    {
        $tag = $this->getTag();
        if ($tag === null) {
            return null;
        }
        return $this->tagManagement->getTagProducts(
            (int)$this->customerSession->getCustomerId(),
            (int)$tag->getTagId(),
            (int)$this->storeManager->getStore()->getId()
        );
    }

    public function getImageUrl(Product $product): string
    {
        return $this->imageHelper->init($product, 'product_small_image')
            ->setImageFile((string)$product->getSmallImage())
            ->resize(400, 400)
            ->getUrl();
    }

    public function formatPrice(Product $product): string
    {
        return $this->priceCurrency->format((float)$product->getFinalPrice(), false);
    }

    public function getFormKey(): string
    {
        return $this->formKey->getFormKey();
    }
}
