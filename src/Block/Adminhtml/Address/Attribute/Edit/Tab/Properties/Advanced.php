<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Address\Attribute\Edit\Tab\Properties;

use Magento\Eav\Model\Entity\Attribute;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * The advanced properties of an attribute of customer addresses.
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
        $this->formHelper->addSimpleYesNoField($fieldSet, 'is_system', (string)__('Is System'));
    }
}
