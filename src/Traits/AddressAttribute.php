<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Traits;

use Infrangible\EavAttributes\Controller\Adminhtml\Attribute;
use Magento\Customer\Api\AddressMetadataInterface;
use Magento\Framework\Phrase;

/**
 * The pages and actions of the attributes of customer addresses.
 *
 * @mixin Attribute
 */
trait AddressAttribute
{
    /**
     * Returns the code of the entity type.
     *
     * @return string
     */
    protected function getEntityTypeCode(): string
    {
        return AddressMetadataInterface::ENTITY_TYPE_ADDRESS;
    }

    /**
     * Returns the ID of the entry in the menu.
     *
     * @return string
     */
    protected function getMenuId(): string
    {
        return 'Infrangible_EavAttributes::address_attributes';
    }

    /**
     * Returns the title of the list.
     *
     * @return Phrase
     */
    protected function getListTitle(): Phrase
    {
        return __('Address Attributes');
    }
}
