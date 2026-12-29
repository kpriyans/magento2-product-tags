<?php
declare(strict_types=1);

namespace Priyanshu\ProductTags\ViewModel;

use Magento\Customer\Model\Session;
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Priyanshu\ProductTags\Api\ProductTagManagementInterface;

class CustomerTags implements ArgumentInterface
{
    public function __construct(
        private readonly Session $customerSession,
        private readonly ProductTagManagementInterface $tagManagement,
        private readonly FormKey $formKey
    ) {
    }

    /** @return array<int, array{tag_id:int, name:string, product_count:int}> */
    public function getTags(): array
    {
        if (!$this->customerSession->isLoggedIn()) {
            return [];
        }
        return $this->tagManagement->getCustomerTagsWithCounts(
            (int)$this->customerSession->getCustomerId()
        );
    }

    public function getFormKey(): string
    {
        return $this->formKey->getFormKey();
    }
}
