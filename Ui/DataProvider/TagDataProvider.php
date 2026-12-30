<?php
declare(strict_types=1);

namespace MageKraft\ProductTags\Ui\DataProvider;

use Magento\Framework\Api\FilterBuilder;
use Magento\Framework\Api\Search\ReportingInterface;
use Magento\Framework\Api\Search\SearchCriteriaBuilder;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Element\UiComponent\DataProvider\DataProvider;

/**
 * Grid data provider. The Pending Tags grid uses a DI virtual type
 * with $statusFilter = 'pending' so it only lists pending tags.
 */
class TagDataProvider extends DataProvider
{
    private bool $statusFilterApplied = false;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        ReportingInterface $reporting,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        RequestInterface $request,
        FilterBuilder $filterBuilder,
        array $meta = [],
        array $data = [],
        private readonly ?string $statusFilter = null
    ) {
        parent::__construct(
            $name,
            $primaryFieldName,
            $requestFieldName,
            $reporting,
            $searchCriteriaBuilder,
            $request,
            $filterBuilder,
            $meta,
            $data
        );
    }

    public function getSearchResult()
    {
        if ($this->statusFilter !== null && !$this->statusFilterApplied) {
            $this->statusFilterApplied = true;
            $this->addFilter(
                $this->filterBuilder
                    ->setField('status')
                    ->setValue($this->statusFilter)
                    ->setConditionType('eq')
                    ->create()
            );
        }
        return parent::getSearchResult();
    }
}
