<?php
declare(strict_types=1);

namespace Priyanshu\ProductTags\Controller\Tag;

use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\Exception\NoSuchEntityException;
use Priyanshu\ProductTags\Api\ProductTagManagementInterface;
use Priyanshu\ProductTags\Model\Config;

class Remove extends AbstractTagAction implements HttpPostActionInterface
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
            $this->tagManagement->removeProduct(
                $this->getCustomerId(),
                (int)$this->getRequest()->getParam('tag_id'),
                (int)$this->getRequest()->getParam('product_id')
            );
            $this->messageManager->addSuccessMessage(__('Tag removed from this product.'));
        } catch (NoSuchEntityException $exception) {
            $this->messageManager->addErrorMessage($exception->getMessage());
        }
        return $referer ? $redirect->setUrl($referer) : $redirect->setPath('producttags/tag/index');
    }
}
