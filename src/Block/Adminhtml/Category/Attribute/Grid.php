<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Category\Attribute;

use Exception;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Helper\Data;
use Magento\Catalog\Model\ResourceModel\Category\Attribute\CollectionFactory;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Collection;

/**
 * The list of the attributes of categories.
 */
class Grid extends \Infrangible\EavAttributes\Block\Adminhtml\Attribute\Grid
{
    /**
     * @param Context $context
     * @param Data $backendHelper
     * @param CollectionFactory $collectionFactory
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        Data $backendHelper,
        protected CollectionFactory $collectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     * Creates the collection of the entity type.
     *
     * @return Collection
     */
    protected function createCollection(): Collection
    {
        return $this->collectionFactory->create();
    }

    /**
     * Adds the columns that only category attributes have.
     *
     * @return $this
     * @throws Exception
     */
    protected function _prepareColumns(): static
    {
        parent::_prepareColumns();

        $this->addColumn(
            'is_global',
            [
                'header'  => __('Scope'),
                'index'   => 'is_global',
                'type'    => 'options',
                'options' => [
                    ScopedAttributeInterface::SCOPE_STORE   => __('Store View'),
                    ScopedAttributeInterface::SCOPE_WEBSITE => __('Website'),
                    ScopedAttributeInterface::SCOPE_GLOBAL  => __('Global')
                ]
            ]
        );

        $this->addColumn(
            'is_searchable',
            [
                'header'  => __('Searchable'),
                'index'   => 'is_searchable',
                'type'    => 'options',
                'options' => ['1' => __('Yes'), '0' => __('No')]
            ]
        );

        return $this;
    }
}
