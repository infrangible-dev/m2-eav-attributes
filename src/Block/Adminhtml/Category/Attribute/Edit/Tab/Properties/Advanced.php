<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Category\Attribute\Edit\Tab\Properties;

use Magento\Eav\Model\Entity\Attribute;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * The advanced properties of a category attribute.
 */
class Advanced extends \Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit\Tab\Properties\Advanced
{
    /**
     * Adds the fields of the entity type.
     *
     * @param Fieldset $fieldSet
     * @param Attribute $attribute
     *
     * @return void
     */
    protected function addEntityFields(Fieldset $fieldSet, Attribute $attribute): void
    {
        $this->formHelper->addSimpleOptionsFieldWithNote(
            $fieldSet,
            'is_global',
            (string)__('Scope'),
            [
                ScopedAttributeInterface::SCOPE_STORE   => __('Store View'),
                ScopedAttributeInterface::SCOPE_WEBSITE => __('Website'),
                ScopedAttributeInterface::SCOPE_GLOBAL  => __('Global')
            ],
            (string)__('Declare attribute value saving scope.')
        );
    }
}
