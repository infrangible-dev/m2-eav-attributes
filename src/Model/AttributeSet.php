<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Model;

use FeWeDev\Base\Variables;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Eav\Model\ResourceModel\Entity\Attribute as AttributeResource;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set as SetResource;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Adds attributes to the default attribute set of their entity type. Magento only loads and saves the values of
 * attributes that belong to the attribute set of the entity.
 */
class AttributeSet
{
    /**
     * @param Config $eavConfig
     * @param SetResource $setResource
     * @param AttributeResource $attributeResource
     * @param Variables $variables
     */
    public function __construct(
        protected Config $eavConfig,
        protected SetResource $setResource,
        protected AttributeResource $attributeResource,
        protected Variables $variables
    ) {
    }

    /**
     * Assigns the default attribute set and group to an attribute without attribute set.
     *
     * They are saved together with the attribute.
     *
     * @param Attribute $attribute
     *
     * @return bool
     * @throws LocalizedException
     */
    public function assign(Attribute $attribute): bool
    {
        if ($this->isAssigned($attribute)) {
            return false;
        }

        $entityType = $this->eavConfig->getEntityType($attribute->getEntityTypeId());
        $attributeSetId = $this->variables->intValue($entityType->getDefaultAttributeSetId());

        $attribute->setAttributeSetId($attributeSetId);
        $attribute->setData(
            'attribute_group_id',
            $this->variables->intValue($this->setResource->getDefaultGroupId($attributeSetId) ?: 0)
        );

        return true;
    }

    /**
     * Adds an attribute that is saved already to the default attribute set, if it does not belong to one.
     *
     * @param Attribute $attribute
     *
     * @return void
     * @throws LocalizedException
     */
    public function add(Attribute $attribute): void
    {
        if ($this->assign($attribute)) {
            $this->attributeResource->saveInSetIncluding($attribute);
        }
    }

    /**
     * Checks if an attribute belongs to an attribute set.
     *
     * @param Attribute $attribute
     *
     * @return bool
     */
    protected function isAssigned(Attribute $attribute): bool
    {
        $attributeId = $this->variables->intValue($attribute->getId() ?? 0);

        if (! $attributeId) {
            return false;
        }

        /** @var AdapterInterface $connection */
        $connection = $this->attributeResource->getConnection();

        $select = $connection->select();
        $select->from($this->attributeResource->getTable('eav_entity_attribute'), ['attribute_id']);
        $select->where('attribute_id = ?', $attributeId);
        $select->limit(1);

        return (bool)$connection->fetchOne($select);
    }
}
