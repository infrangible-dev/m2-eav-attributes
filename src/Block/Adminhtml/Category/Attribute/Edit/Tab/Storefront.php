<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Category\Attribute\Edit\Tab;

use Magento\Eav\Model\Entity\Attribute;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * The storefront properties of a category attribute.
 */
class Storefront extends \Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit\Tab\Storefront
{
    /**
     * Adds the fields of the entity type.
     *
     * @param Fieldset $fieldSet
     *
     * @return void
     */
    protected function addEntityFields(Fieldset $fieldSet): void
    {
        $this->formHelper->addSimpleIntegerField($fieldSet, 'position', (string)__('Position'));
        $this->formHelper->addSimpleYesNoField($fieldSet, 'is_searchable', (string)__('Use in Search'));
        $this->formHelper->addSimpleYesNoField(
            $fieldSet,
            'is_html_allowed_on_front',
            (string)__('Allow HTML Tags on Storefront')
        );
        $this->formHelper->addSimpleYesNoField($fieldSet, 'is_wysiwyg_enabled', (string)__('WYSIWYG Enabled'));
    }

    /**
     * Returns the values of the fields. New attributes allow HTML, like the ones of products.
     *
     * @param Attribute $attribute
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getFieldValues(Attribute $attribute): array
    {
        $values = parent::getFieldValues($attribute);

        if (! $attribute->getId()) {
            $values += ['is_html_allowed_on_front' => 1];
        }

        return $values;
    }
}
