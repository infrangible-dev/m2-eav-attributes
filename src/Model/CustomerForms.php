<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Model;

use Infrangible\EavAttributes\Model\Config\Source\Form\Address as AddressSource;
use Infrangible\EavAttributes\Model\Config\Source\Form\Customer as CustomerSource;
use Magento\Customer\Model\ResourceModel\Attribute as CustomerAttributeResource;
use Magento\Eav\Model\Entity\Attribute;

/**
 * The forms that contain an attribute of a customer or an address.
 */
class CustomerForms
{
    /**
     * @param CustomerAttributeResource $attributeResource
     * @param CustomerSource $customerSource
     * @param AddressSource $addressSource
     */
    public function __construct(
        protected CustomerAttributeResource $attributeResource,
        protected CustomerSource $customerSource,
        protected AddressSource $addressSource
    ) {
    }

    /**
     * Returns the codes of the forms that contain an attribute.
     *
     * @param Attribute $attribute
     *
     * @return string[]
     */
    public function getFormCodes(Attribute $attribute): array
    {
        return $attribute->getId() ? array_map('strval', $this->attributeResource->getUsedInForms($attribute)) : [];
    }

    /**
     * Assigns the selected forms to an attribute, which are saved together with it.
     *
     * Forms that cannot be selected, for example the ones of other extensions, stay assigned.
     *
     * @param Attribute $attribute
     * @param array $selectedFormCodes
     *
     * @return void
     * @phpstan-param array<int|string, mixed> $selectedFormCodes
     */
    public function assign(Attribute $attribute, array $selectedFormCodes): void
    {
        $availableFormCodes = array_column(
            array_merge($this->customerSource->toOptionArray(), $this->addressSource->toOptionArray()),
            'value'
        );

        $attribute->setData(
            'used_in_forms',
            array_values(
                array_unique(
                    array_merge(
                        array_diff($this->getFormCodes($attribute), $availableFormCodes),
                        array_intersect($availableFormCodes, $selectedFormCodes)
                    )
                )
            )
        );
    }
}
