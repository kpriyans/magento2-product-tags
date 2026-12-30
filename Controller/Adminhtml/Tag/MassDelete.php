<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Controller\Adminhtml\Tag;

use MageKraft\ProductTags\Model\Tag;

class MassDelete extends AbstractMassAction
{
    protected function processTag(Tag $tag): void
    {
        $tag->delete();
    }

    protected function successMessage(int $count): string
    {
        return '%1 tag(s) deleted.';
    }
}
