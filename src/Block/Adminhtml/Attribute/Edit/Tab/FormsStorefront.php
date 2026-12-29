<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit\Tab;

use Magento\Framework\Data\Form\Element\Fieldset;
use Magento\Framework\Phrase;

/**
 * The storefront properties of an attribute that belongs to forms, which are the ones of customers and addresses.
 */
abstract class FormsStorefront extends Storefront
{
    /**
     * Returns the forms that can contain the attribute.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: Phrase}>
     */
    abstract protected function getFormOptions(): array;

    /**
     * Adds the fields of the entity type.
     *
     * @param Fieldset $fieldSet
     *
     * @return void
     */
    protected function addEntityFields(Fieldset $fieldSet): void
    {
        $this->formHelper->addSimpleIntegerField($fieldSet, 'sort_order', (string)__('Sort Order'));
        $this->formHelper->addSimpleIntegerField($fieldSet, 'multiline_count', (string)__('Multiline Count'));
        $this->formHelper->addSimpleOptionsMultiSelectField(
            $fieldSet,
            'customer_forms',
            (string)__('Customer Forms'),
            $this->getFormOptions()
        );
    }
}
