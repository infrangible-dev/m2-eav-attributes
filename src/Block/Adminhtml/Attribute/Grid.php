<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Attribute;

use Magento\Eav\Block\Adminhtml\Attribute\Grid\AbstractGrid;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Collection;

/**
 * The list of the attributes.
 */
abstract class Grid extends AbstractGrid
{
    /**
     * Sets the route of the links.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_module = 'eav_attribute';

        parent::_construct();
    }

    /**
     * Creates the collection of the entity type.
     *
     * @return Collection
     */
    abstract protected function createCollection(): Collection;

    /**
     * Prepares the attributes, without the ones that Magento hides.
     *
     * @return $this
     */
    protected function _prepareCollection(): static
    {
        $collection = $this->createCollection();
        $collection->addFieldToFilter('additional_table.is_visible', '1');

        $this->setCollection($collection);

        parent::_prepareCollection();

        return $this;
    }
}
