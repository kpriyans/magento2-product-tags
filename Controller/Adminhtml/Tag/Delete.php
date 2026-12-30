<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Adminhtml\Tag;

use Magento\Framework\Controller\ResultInterface;

class Delete extends AbstractTagAction
{
    public function execute(): ResultInterface
    {
        $tagId = (int)$this->getRequest()->getParam('tag_id');
        $tag = $tagId ? $this->tagFactory->create()->load($tagId) : null;
        if ($tag && $tag->getTagId()) {
            // Product assignments are removed by FK ON DELETE CASCADE.
            $tag->delete();
            $this->messageManager->addSuccessMessage(__('Tag deleted.'));
        } else {
            $this->messageManager->addErrorMessage(__('This tag no longer exists.'));
        }
        return $this->redirectBack();
    }
}
