<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit\Tab;

use Infrangible\BackendWidget\Helper\Form;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Form\Generic;
use Magento\Eav\Block\Adminhtml\Attribute\PropertyLocker;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Framework\Data\Form\Element\Fieldset;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;

/**
 * The storefront properties of an attribute.
 */
abstract class Storefront extends Generic
{
    /**
     * @param Context $context
     * @param Registry $registry
     * @param FormFactory $formFactory
     * @param Form $formHelper
     * @param PropertyLocker $propertyLocker
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        FormFactory $formFactory,
        protected Form $formHelper,
        protected PropertyLocker $propertyLocker,
        array $data = []
    ) {
        parent::__construct($context, $registry, $formFactory, $data);
    }

    /**
     * Adds the fields of the entity type.
     *
     * @param Fieldset $fieldSet
     *
     * @return void
     */
    abstract protected function addEntityFields(Fieldset $fieldSet): void;

    /**
     * Returns the values of the fields.
     *
     * @param Attribute $attribute
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getFieldValues(Attribute $attribute): array
    {
        /** @phpstan-var array<string, mixed> $values */
        $values = $attribute->getData();

        return $values;
    }

    /**
     * Prepares the fields.
     *
     * @return $this
     * @throws LocalizedException
     */
    protected function _prepareForm(): static
    {
        /** @var Attribute $attribute */
        $attribute = $this->_coreRegistry->registry('entity_attribute');

        $form = $this->formHelper->createSimpleForm('edit_form', $this->getUrl('*/*/save'));

        $fieldSet = $form->addFieldset('storefront_fieldset', ['legend' => __('Storefront Properties')]);

        $this->addEntityFields($fieldSet);

        $this->setForm($form);
        $form->setValues($this->getFieldValues($attribute));
        $this->propertyLocker->lock($form);

        parent::_prepareForm();

        return $this;
    }
}
