<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Adminhtml\Tag;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use MageKraft\ProductTags\Model\TagFactory;

abstract class AbstractTagAction extends Action
{
    public const ADMIN_RESOURCE = 'MageKraft_ProductTags::manage_tags';

    public function __construct(
        Context $context,
        protected readonly TagFactory $tagFactory
    ) {
        parent::__construct($context);
    }

    protected function redirectBack(): Redirect
    {
        $redirect = $this->resultRedirectFactory->create();
        $referer = $this->_redirect->getRefererUrl();
        if ($referer) {
            return $redirect->setUrl($referer);
        }
        return $redirect->setPath('*/*/index');
    }

    protected function setTagStatus(int $tagId, string $status): bool
    {
        $tag = $this->tagFactory->create()->load($tagId);
        if (!$tag->getTagId()) {
            return false;
        }
        $tag->setStatus($status)->save();
        return true;
    }
}
