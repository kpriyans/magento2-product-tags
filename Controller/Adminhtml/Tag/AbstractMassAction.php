<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Adminhtml\Tag;

use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultInterface;
use Magento\Ui\Component\MassAction\Filter;
use MageKraft\ProductTags\Model\ResourceModel\Tag\CollectionFactory;
use MageKraft\ProductTags\Model\TagFactory;

abstract class AbstractMassAction extends AbstractTagAction
{
    public function __construct(
        Context $context,
        TagFactory $tagFactory,
        protected readonly Filter $filter,
        protected readonly CollectionFactory $collectionFactory
    ) {
        parent::__construct($context, $tagFactory);
    }

    abstract protected function processTag(\MageKraft\ProductTags\Model\Tag $tag): void;

    abstract protected function successMessage(int $count): string;

    public function execute(): ResultInterface
    {
        $collection = $this->filter->getCollection($this->collectionFactory->create());
        $count = 0;
        foreach ($collection as $tag) {
            $this->processTag($tag);
            $count++;
        }
        if ($count) {
            $this->messageManager->addSuccessMessage(__($this->successMessage($count), $count));
        } else {
            $this->messageManager->addErrorMessage(__('No tags were selected.'));
        }
        return $this->redirectBack();
    }
}
