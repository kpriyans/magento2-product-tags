<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Adminhtml\Tag;

use Magento\Framework\Controller\ResultInterface;
use MageKraft\ProductTags\Model\Tag\Status;

class Approve extends AbstractTagAction
{
    public function execute(): ResultInterface
    {
        $tagId = (int)$this->getRequest()->getParam('tag_id');
        if ($tagId && $this->setTagStatus($tagId, Status::APPROVED)) {
            $this->messageManager->addSuccessMessage(__('Tag approved.'));
        } else {
            $this->messageManager->addErrorMessage(__('This tag no longer exists.'));
        }
        return $this->redirectBack();
    }
}
