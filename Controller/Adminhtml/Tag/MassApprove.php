<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Adminhtml\Tag;

use MageKraft\ProductTags\Model\Tag;
use MageKraft\ProductTags\Model\Tag\Status;

class MassApprove extends AbstractMassAction
{
    protected function processTag(Tag $tag): void
    {
        $tag->setStatus(Status::APPROVED)->save();
    }

    protected function successMessage(int $count): string
    {
        return '%1 tag(s) approved.';
    }
}
