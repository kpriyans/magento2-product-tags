<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;
use MageKraft\ProductTags\Model\Tag\Status;

class TagActions extends Column
{
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource): array
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                $tagId = (int)($item['tag_id'] ?? 0);
                if (!$tagId) {
                    continue;
                }
                $actions = [];
                if (($item['status'] ?? '') !== Status::APPROVED) {
                    $actions['approve'] = [
                        'href' => $this->urlBuilder->getUrl(
                            'magekraft_producttags/tag/approve',
                            ['tag_id' => $tagId]
                        ),
                        'label' => __('Approve'),
                    ];
                }
                if (($item['status'] ?? '') !== Status::REJECTED) {
                    $actions['reject'] = [
                        'href' => $this->urlBuilder->getUrl(
                            'magekraft_producttags/tag/reject',
                            ['tag_id' => $tagId]
                        ),
                        'label' => __('Reject'),
                        'confirm' => [
                            'title' => __('Reject tag'),
                            'message' => __('Reject this tag? The customer keeps their private tag.'),
                        ],
                    ];
                }
                $actions['delete'] = [
                    'href' => $this->urlBuilder->getUrl(
                        'magekraft_producttags/tag/delete',
                        ['tag_id' => $tagId]
                    ),
                    'label' => __('Delete'),
                    'confirm' => [
                        'title' => __('Delete tag'),
                        'message' => __('Delete this tag and all its product assignments?'),
                    ],
                ];
                $item[$this->getData('name')] = $actions;
            }
        }
        return $dataSource;
    }
}
