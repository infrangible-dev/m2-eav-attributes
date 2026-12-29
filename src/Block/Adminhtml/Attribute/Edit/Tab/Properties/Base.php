<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit\Tab\Properties;

use Magento\Eav\Block\Adminhtml\Attribute\Edit\Main\AbstractMain;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Data\Form\Element\Fieldset;
use Magento\Framework\Phrase;

/**
 * The first fields of the form of an attribute. The other ones of Magento follow in the advanced properties.
 */
class Base extends AbstractMain
{
    /**
     * Prepares the fields.
     *
     * @return $this
     */
    protected function _prepareForm(): static
    {
        parent::_prepareForm();

        $form = $this->getForm();

        /** @var Fieldset $fieldset */
        $fieldset = $form->getElement('base_fieldset');

        $fieldIds = ['attribute_code', 'is_unique', 'frontend_class'];

        /** @var AbstractElement $element */
        foreach ($fieldset->getElements() as $element) {
            if (str_starts_with((string)$element->getId(), 'default_value')) {
                $fieldIds[] = (string)$element->getId();
            }
        }

        foreach ($fieldIds as $fieldId) {
            $fieldset->removeField($fieldId);
        }

        /** @var AbstractElement $inputType */
        $inputType = $form->getElement('frontend_input');
        $inputType->setData('label', __('Input Type for Store Owner'));
        $inputType->setData('title', __('Input Type for Store Owner'));
        $inputType->setData(
            'values',
            array_merge((array)$inputType->getData('values'), $this->getAdditionalInputTypes())
        );

        return $this;
    }

    /**
     * Returns further input types of the entity type.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: Phrase}>
     */
    protected function getAdditionalInputTypes(): array
    {
        return [];
    }
}
