<?php
declare(strict_types=1);

namespace Priyanshu\ProductTags\Controller\Tag;

use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\Exception\LocalizedException;
use Priyanshu\ProductTags\Api\ProductTagManagementInterface;
use Priyanshu\ProductTags\Model\Config;

class Assign extends AbstractTagAction implements HttpPostActionInterface
{
    public function __construct(
        Context $context,
        Session $customerSession,
        Config $config,
        FormKeyValidator $formKeyValidator,
        private readonly ProductTagManagementInterface $tagManagement
    ) {
        parent::__construct($context, $customerSession, $config, $formKeyValidator);
    }

    public function execute(): ResultInterface|ResponseInterface
    {
        $redirect = $this->resultRedirectFactory->create();
        $referer = $this->_redirect->getRefererUrl();
        if (!$this->isAvailable() || !$this->formKeyValidator->validate($this->getRequest())) {
            return $redirect->setPath('customer/account/login');
        }
        try {
            $tag = $this->tagManagement->assignTag(
                $this->getCustomerId(),
                (int)$this->getRequest()->getParam('product_id'),
                (string)$this->getRequest()->getParam('tag_name', '')
            );
            $this->messageManager->addSuccessMessage(
                __('Tagged as #%1. Find it anytime in My Account → My Product Tags.', $tag->getName())
            );
        } catch (LocalizedException $exception) {
            $this->messageManager->addErrorMessage($exception->getMessage());
        }
        return $referer ? $redirect->setUrl($referer) : $redirect->setPath('producttags/tag/index');
    }
}
