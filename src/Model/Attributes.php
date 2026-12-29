<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Model;

use Exception;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\ResourceModel\Attribute as CategoryAttributeResource;
use Magento\Catalog\Model\ResourceModel\Eav\AttributeFactory as CategoryAttributeFactory;
use Magento\Customer\Model\AttributeFactory as CustomerAttributeFactory;
use Magento\Customer\Model\ResourceModel\Attribute as CustomerAttributeResource;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Eav\Model\ResourceModel\Entity\Attribute as AttributeResource;
use Magento\Framework\Exception\LocalizedException;

/**
 * Creates, loads, saves and deletes the attributes of categories, customers and addresses.
 */
class Attributes
{
    /**
     * @param Config $eavConfig
     * @param CategoryAttributeFactory $categoryAttributeFactory
     * @param CategoryAttributeResource $categoryAttributeResource
     * @param CustomerAttributeFactory $customerAttributeFactory
     * @param CustomerAttributeResource $customerAttributeResource
     */
    public function __construct(
        protected Config $eavConfig,
        protected CategoryAttributeFactory $categoryAttributeFactory,
        protected CategoryAttributeResource $categoryAttributeResource,
        protected CustomerAttributeFactory $customerAttributeFactory,
        protected CustomerAttributeResource $customerAttributeResource
    ) {
    }

    /**
     * Creates an attribute of an entity type.
     *
     * @param string $entityTypeCode
     *
     * @return Attribute
     * @throws LocalizedException
     */
    public function create(string $entityTypeCode): Attribute
    {
        $attribute = $entityTypeCode === Category::ENTITY ? $this->categoryAttributeFactory->create() :
            $this->customerAttributeFactory->create();

        $attribute->setEntityTypeId((string)$this->eavConfig->getEntityType($entityTypeCode)->getEntityTypeId());

        return $attribute;
    }

    /**
     * Loads an attribute, if it exists and belongs to the entity type.
     *
     * @param string $entityTypeCode
     * @param int $attributeId
     *
     * @return Attribute|null
     * @throws LocalizedException
     */
    public function load(string $entityTypeCode, int $attributeId): ?Attribute
    {
        $attribute = $this->create($entityTypeCode);
        $entityTypeId = $attribute->getEntityTypeId();

        $this->getResource($entityTypeCode)->load($attribute, $attributeId);

        return $attribute->getId() && $attribute->getEntityTypeId() == $entityTypeId ? $attribute : null;
    }

    /**
     * Checks if the entity type has an attribute with a code.
     *
     * @param string $entityTypeCode
     * @param string $attributeCode
     *
     * @return bool
     * @throws LocalizedException
     */
    public function exists(string $entityTypeCode, string $attributeCode): bool
    {
        $attribute = $this->create($entityTypeCode);

        return $this->getResource($entityTypeCode)->loadByCode(
            $attribute,
            (int)$attribute->getEntityTypeId(),
            $attributeCode
        );
    }

    /**
     * Saves an attribute.
     *
     * @param string $entityTypeCode
     * @param Attribute $attribute
     *
     * @return void
     * @throws Exception
     */
    public function save(string $entityTypeCode, Attribute $attribute): void
    {
        $this->getResource($entityTypeCode)->save($attribute);
    }

    /**
     * Deletes an attribute.
     *
     * @param string $entityTypeCode
     * @param Attribute $attribute
     *
     * @return void
     * @throws Exception
     */
    public function delete(string $entityTypeCode, Attribute $attribute): void
    {
        $this->getResource($entityTypeCode)->delete($attribute);
    }

    /**
     * Returns the resource model of the attributes of an entity type.
     *
     * @param string $entityTypeCode
     *
     * @return AttributeResource
     */
    protected function getResource(string $entityTypeCode): AttributeResource
    {
        return $entityTypeCode === Category::ENTITY ? $this->categoryAttributeResource :
            $this->customerAttributeResource;
    }
}
