<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Setup\Patch\Data;

use FeWeDev\Base\Variables;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Category\Attribute\Backend\Image;
use Magento\Catalog\Model\ResourceModel\Category\Attribute\CollectionFactory;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Lets Magento save the uploaded images of the category attributes that were created before version 2.1.
 */
class CategoryImageBackend implements DataPatchInterface
{
    /**
     * @param CollectionFactory $collectionFactory
     * @param EavSetupFactory $eavSetupFactory
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param Variables $variables
     */
    public function __construct(
        protected CollectionFactory $collectionFactory,
        protected EavSetupFactory $eavSetupFactory,
        protected ModuleDataSetupInterface $moduleDataSetup,
        protected Variables $variables
    ) {
    }

    /**
     * Sets the model that saves images for the attributes without one.
     *
     * @return $this
     */
    public function apply(): static
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('is_user_defined', '1');
        $collection->addFieldToFilter('frontend_input', 'media_image');

        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

        /** @var Attribute $attribute */
        foreach ($collection as $attribute) {
            if (! $attribute->getData('backend_model')) {
                $eavSetup->updateAttribute(
                    Category::ENTITY,
                    $this->variables->intValue($attribute->getId()),
                    'backend_model',
                    Image::class
                );
            }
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
        return [CategoryAttributeSet::class];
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
