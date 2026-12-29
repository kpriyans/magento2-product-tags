<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Tag;

use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use MageKraft\ProductTags\Model\Config;

abstract class AbstractTagAction extends Action
{
    public function __construct(
        Context $context,
        protected readonly Session $customerSession,
        protected readonly Config $config,
        protected readonly FormKeyValidator $formKeyValidator
    ) {
        parent::__construct($context);
    }

    protected function isAvailable(): bool
    {
        return $this->config->isEnabled() && $this->customerSession->isLoggedIn();
    }

    protected function getCustomerId(): int
    {
        return (int)$this->customerSession->getCustomerId();
    }
}
