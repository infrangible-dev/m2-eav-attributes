<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Address;

use Magento\Backend\Block\Widget\Grid\Container;

/**
 * The page with the list of the attributes of customer addresses.
 */
class Attribute extends Container
{
    /**
     * Sets the list and the title.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_controller = 'adminhtml_address_attribute';
        $this->_blockGroup = 'Infrangible_EavAttributes';
        $this->_headerText = (string)__('Address Attributes');
        $this->_addButtonLabel = (string)__('Add New Attribute');

        parent::_construct();
    }
}
