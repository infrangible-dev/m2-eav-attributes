<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Traits;

use Infrangible\EavAttributes\Controller\Adminhtml\Attribute;
use Magento\Customer\Model\Customer;
use Magento\Framework\Phrase;

/**
 * The pages and actions of the attributes of customers.
 *
 * @mixin Attribute
 */
trait CustomerAttribute
{
    /**
     * Returns the code of the entity type.
     *
     * @return string
     */
    protected function getEntityTypeCode(): string
    {
        return Customer::ENTITY;
    }

    /**
     * Returns the ID of the entry in the menu.
     *
     * @return string
     */
    protected function getMenuId(): string
    {
        return 'Infrangible_EavAttributes::customer_attributes';
    }

    /**
     * Returns the title of the list.
     *
     * @return Phrase
     */
    protected function getListTitle(): Phrase
    {
        return __('Customer Attributes');
    }
}
