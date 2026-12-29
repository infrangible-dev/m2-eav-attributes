<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit\Tab\Properties;

use DateTimeZone;
use Exception;
use Infrangible\BackendWidget\Helper\Form;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Form\Generic;
use Magento\Eav\Block\Adminhtml\Attribute\PropertyLocker;
use Magento\Eav\Helper\Data;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Framework\Data\Form\Element\Fieldset;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Framework\Stdlib\DateTime;

/**
 * The advanced properties of an attribute.
 */
abstract class Advanced extends Generic
{
    /**
     * @param Context $context
     * @param Registry $registry
     * @param FormFactory $formFactory
     * @param Form $formHelper
     * @param Data $eavHelper
     * @param PropertyLocker $propertyLocker
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        FormFactory $formFactory,
        protected Form $formHelper,
        protected Data $eavHelper,
        protected PropertyLocker $propertyLocker,
        array $data = []
    ) {
        parent::__construct($context, $registry, $formFactory, $data);
    }

    /**
     * Adds the fields of the entity type.
     *
     * @param Fieldset $fieldSet
     * @param Attribute $attribute
     *
     * @return void
     */
    abstract protected function addEntityFields(Fieldset $fieldSet, Attribute $attribute): void;

    /**
     * Prepares the fields.
     *
     * @return $this
     * @throws LocalizedException
     */
    protected function _prepareForm(): static
    {
        $attribute = $this->getAttribute();

        $form = $this->formHelper->createSimpleForm('edit_form', $this->getUrl('*/*/save'));

        $fieldSet = $form->addFieldset(
            'advanced_fieldset',
            ['legend' => __('Advanced Attribute Properties'), 'collapsable' => true]
        );

        $this->formHelper->addSimpleTextFieldWithNoteAndClass(
            $fieldSet,
            'attribute_code',
            (string)__('Attribute Code'),
            (string)__(
                'This is used internally. Make sure you don\'t use spaces or more than %1 symbols.',
                Attribute::ATTRIBUTE_CODE_MAX_LENGTH
            ),
            sprintf('validate-code validate-length maximum-length-%d', Attribute::ATTRIBUTE_CODE_MAX_LENGTH),
            false,
            false,
            (bool)$attribute->getId()
        );

        $this->addDefaultValueFields($fieldSet, $attribute);

        $this->formHelper->addSimpleYesNoField(
            $fieldSet,
            'is_unique',
            (string)__('Unique Value'),
            false,
            false,
            $attribute->getId() && ! $attribute->getIsUserDefined()
        );

        $this->formHelper->addSimpleOptionsField(
            $fieldSet,
            'frontend_class',
            (string)__('Input Validation for Store Owner'),
            $this->eavHelper->getFrontendClasses((string)$attribute->getEntityType()->getEntityTypeCode())
        );

        $this->addEntityFields($fieldSet, $attribute);

        $this->setForm($form);
        $this->propertyLocker->lock($form);

        return $this;
    }

    /**
     * Adds a field for the default value of each input type. The script of the page shows the one that fits.
     *
     * @param Fieldset $fieldSet
     * @param Attribute $attribute
     *
     * @return void
     * @throws LocalizedException
     */
    protected function addDefaultValueFields(Fieldset $fieldSet, Attribute $attribute): void
    {
        $label = (string)__('Default Value');
        $value = $attribute->getDefaultValue();
        $inputType = $attribute->getFrontendInput();

        $this->formHelper->addSimpleTextFieldWithValue($fieldSet, 'default_value_text', $label, $value);
        $this->formHelper->addSimpleYesNoField($fieldSet, 'default_value_yesno', $label);
        $this->formHelper->addSimpleDateFieldWithValue(
            $fieldSet,
            'default_value_date',
            $label,
            $inputType === 'date' ? $value : null
        );
        $this->formHelper->addSimpleDateTimeFieldWithValue(
            $fieldSet,
            'default_value_datetime',
            $label,
            $inputType === 'datetime' ? $this->getLocalizedDateTime((string)$value) : null
        );
        $this->formHelper->addSimpleTextareaFieldWithValue($fieldSet, 'default_value_textarea', $label, $value);
    }

    /**
     * Sets the values of the fields.
     *
     * @return $this
     */
    protected function _initFormValues(): static
    {
        $attribute = $this->getAttribute();

        $this->getForm()->addValues((array)$attribute->getData());

        if ($attribute->getFrontendInput() === 'boolean') {
            $this->getForm()->addValues(['default_value_yesno' => $attribute->getDefaultValue()]);
        }

        parent::_initFormValues();

        return $this;
    }

    /**
     * Returns the attribute of the page.
     *
     * @return Attribute
     */
    protected function getAttribute(): Attribute
    {
        /** @var Attribute $attribute */
        $attribute = $this->_coreRegistry->registry('entity_attribute');

        return $attribute;
    }

    /**
     * Converts a time of the database into the time zone of the shop.
     *
     * @param string $value
     *
     * @return string
     * @throws LocalizedException
     */
    protected function getLocalizedDateTime(string $value): string
    {
        if ($value === '') {
            return '';
        }

        try {
            $date = $this->_localeDate->date($value, null, false);
            $date->setTimezone(new DateTimeZone($this->_localeDate->getConfigTimezone()));
        } catch (Exception) {
            throw new LocalizedException(__('The default date is invalid.'));
        }

        return $date->format(DateTime::DATETIME_PHP_FORMAT);
    }
}
