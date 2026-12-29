<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Setup\Patch\Data;

use Infrangible\EavAttributes\Model\AttributeSet;
use Magento\Catalog\Model\ResourceModel\Category\Attribute\CollectionFactory;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Adds the category attributes that version 1 created to the attribute set of the categories. Without attribute set,
 * Magento does not save their values.
 */
class CategoryAttributeSet implements DataPatchInterface
{
    /**
     * @param CollectionFactory $collectionFactory
     * @param AttributeSet $attributeSet
     */
    public function __construct(
        protected CollectionFactory $collectionFactory,
        protected AttributeSet $attributeSet
    ) {
    }

    /**
     * Adds the attributes that do not belong to an attribute set.
     *
     * @return $this
     * @throws LocalizedException
     */
    public function apply(): static
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('is_user_defined', '1');

        /** @var Attribute $attribute */
        foreach ($collection as $attribute) {
            $this->attributeSet->add($attribute);
        }

        return $this;
    }

    /**
     * Returns the patches that have to be applied before.
     *
     * @return string[]
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * Returns the former names of this patch.
     *
     * @return string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}
