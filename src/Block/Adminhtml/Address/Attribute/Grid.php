<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Address\Attribute;

use Magento\Backend\Block\Template\Context;
use Magento\Backend\Helper\Data;
use Magento\Customer\Model\ResourceModel\Address\Attribute\CollectionFactory;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Collection;

/**
 * The list of the attributes of customer addresses.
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
}
