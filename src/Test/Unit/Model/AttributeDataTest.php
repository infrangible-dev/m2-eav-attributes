<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Test\Unit\Model;

use Infrangible\EavAttributes\Model\AttributeData;
use Magento\Catalog\Helper\Product;
use Magento\Catalog\Model\Category\Attribute\Backend\Image;
use Magento\Catalog\Model\Product\Attribute\Frontend\Inputtype\Presentation;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute as CategoryAttribute;
use Magento\Eav\Model\Entity\Attribute;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;

/**
 * Tests the data that is saved in an attribute.
 */
#[AllowMockObjectsWithoutExpectations]
class AttributeDataTest extends TestCase
{
    /**
     * Tests a new attribute, which gets its type and models from the input type.
     *
     * @return void
     */
    public function testNewAttribute(): void
    {
        $attribute = $this->createAttribute(Attribute::class, null);

        $data = $this->createAttributeData()->prepare(
            $attribute,
            ['frontend_input' => 'text', 'default_value_text' => '5', 'entity_type_id' => '1']
        );

        $this->assertSame('varchar', $data[ 'backend_type' ]);
        $this->assertSame('SourceModel', $data[ 'source_model' ]);
        $this->assertSame(1, $data[ 'is_user_defined' ]);
        $this->assertSame('5', $data[ 'default_value' ]);
        $this->assertArrayNotHasKey('entity_type_id', $data);
    }

    /**
     * Tests that the code and the models of a saved attribute are not changed.
     *
     * @return void
     */
    public function testSavedAttribute(): void
    {
        $data = $this->createAttributeData()->prepare(
            $this->createAttribute(Attribute::class, 5),
            ['attribute_code' => 'other', 'is_unique' => '1']
        );

        $this->assertSame(['is_unique' => '1', 'frontend_input' => 'text'], $data);
    }

    /**
     * Tests that the editor of a text area is saved, which Magento switches off.
     *
     * @return void
     */
    public function testEditor(): void
    {
        $attribute = $this->createAttribute(CategoryAttribute::class, null);
        $attributeData = $this->createAttributeData();

        $data = $attributeData->prepare($attribute, ['frontend_input' => 'textarea', 'is_wysiwyg_enabled' => '1']);
        $this->assertSame('1', $data[ 'is_wysiwyg_enabled' ]);

        $data = $attributeData->prepare($attribute, ['frontend_input' => 'texteditor', 'is_wysiwyg_enabled' => '0']);
        $this->assertSame(1, $data[ 'is_wysiwyg_enabled' ]);
        $this->assertSame('textarea', $data[ 'frontend_input' ]);
    }

    /**
     * Tests that only the images of categories get the model that saves the uploaded file.
     *
     * @return void
     */
    public function testCategoryImage(): void
    {
        $attributeData = $this->createAttributeData();
        $attribute = $this->createAttribute(CategoryAttribute::class, null);

        $data = $attributeData->prepare($attribute, ['frontend_input' => 'media_image']);
        $this->assertSame(Image::class, $data[ 'backend_model' ]);

        $data = $attributeData->prepare($attribute, ['frontend_input' => 'text']);
        $this->assertNull($data[ 'backend_model' ]);
    }

    /**
     * Creates the object.
     *
     * @return AttributeData
     */
    private function createAttributeData(): AttributeData
    {
        $productHelper = $this->createMock(Product::class);
        $productHelper->method('getAttributeSourceModelByInputType')->willReturn('SourceModel');

        return new AttributeData(new Presentation(), $productHelper);
    }

    /**
     * Creates an attribute with the input type "text".
     *
     * @param string $className
     * @param int|null $attributeId
     *
     * @return Attribute
     * @phpstan-param class-string<Attribute> $className
     */
    private function createAttribute(string $className, ?int $attributeId): Attribute
    {
        $attribute = $this->createMock($className);
        $attribute->method('getId')->willReturn($attributeId);
        $attribute->method('getFrontendInput')->willReturn('text');
        $attribute->method('getBackendTypeByInput')->willReturn('varchar');
        $attribute->method('getDefaultValueByInput')->willReturn('default_value_text');

        return $attribute;
    }
}
