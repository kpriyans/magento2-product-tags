<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Adminhtml\Tag;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\View\Result\PageFactory;

class Pending extends Action
{
    public const ADMIN_RESOURCE = 'MageKraft_ProductTags::pending_tags';

    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    public function execute(): ResultInterface
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('MageKraft_ProductTags::pending_tags');
        $resultPage->getConfig()->getTitle()->prepend(__('Pending Tags'));
        return $resultPage;
    }
}
