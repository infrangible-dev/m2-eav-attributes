<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Plugin\Catalog\Model\Category;

use Infrangible\EavAttributes\Model\CategoryForm;
use Magento\Catalog\Model\Category;
use Magento\Eav\Model\Config;
use Magento\Framework\Exception\LocalizedException;

/**
 * Adds the attributes without field to the form of the categories.
 */
class DataProvider
{
    /**
     * @param CategoryForm $categoryForm
     * @param Config $eavConfig
     */
    public function __construct(protected CategoryForm $categoryForm, protected Config $eavConfig)
    {
    }

    /**
     * Adds the fields before Magento adds the checkboxes "Use Default Value" for the store views.
     *
     * @param Category\DataProvider $subject
     * @param array $result
     * @phpstan-param array<string, mixed> $result
     *
     * @return array
     * @phpstan-return array<string, mixed>
     * @throws LocalizedException
     */
    public function afterPrepareMeta(Category\DataProvider $subject, array $result): array
    {
        $attributesMeta = $subject->getAttributesMeta($this->eavConfig->getEntityType(Category::ENTITY));

        return $this->categoryForm->addMissingFields($result, $attributesMeta);
    }
}
