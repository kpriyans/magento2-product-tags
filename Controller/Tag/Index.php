<?php
declare(strict_types=1);

namespace Priyanshu\ProductTags\Controller\Tag;

use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Framework\View\Result\PageFactory;
use Priyanshu\ProductTags\Model\Config;

class Index extends AbstractTagAction implements HttpGetActionInterface
{
    public function __construct(
        Context $context,
        Session $customerSession,
        Config $config,
        FormKeyValidator $formKeyValidator,
        private readonly PageFactory $pageFactory
    ) {
        parent::__construct($context, $customerSession, $config, $formKeyValidator);
    }

    public function execute(): ResultInterface|ResponseInterface
    {
        if (!$this->customerSession->isLoggedIn()) {
            $this->customerSession->setBeforeAuthUrl($this->_url->getUrl('producttags/tag/index'));
            return $this->resultRedirectFactory->create()->setPath('customer/account/login');
        }
        if (!$this->config->isEnabled()) {
            return $this->resultRedirectFactory->create()->setPath('customer/account');
        }
        $page = $this->pageFactory->create();
        $page->getConfig()->getTitle()->set(__('My Product Tags'));
        return $page;
    }
}
