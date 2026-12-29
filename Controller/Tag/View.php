<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Tag;

use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Result\PageFactory;
use MageKraft\ProductTags\Api\ProductTagManagementInterface;
use MageKraft\ProductTags\Model\Config;

class View extends AbstractTagAction implements HttpGetActionInterface
{
    public function __construct(
        Context $context,
        Session $customerSession,
        Config $config,
        FormKeyValidator $formKeyValidator,
        private readonly PageFactory $pageFactory,
        private readonly ProductTagManagementInterface $tagManagement
    ) {
        parent::__construct($context, $customerSession, $config, $formKeyValidator);
    }

    public function execute(): ResultInterface|ResponseInterface
    {
        if (!$this->isAvailable()) {
            return $this->resultRedirectFactory->create()->setPath('customer/account/login');
        }
        try {
            $tag = $this->tagManagement->getOwnedTag(
                $this->getCustomerId(),
                (int)$this->getRequest()->getParam('id')
            );
        } catch (NoSuchEntityException) {
            $this->messageManager->addErrorMessage(__('This tag does not exist.'));
            return $this->resultRedirectFactory->create()->setPath('producttags/tag/index');
        }
        $page = $this->pageFactory->create();
        $page->getConfig()->getTitle()->set(__('#%1', $tag->getName()));
        return $page;
    }
}
