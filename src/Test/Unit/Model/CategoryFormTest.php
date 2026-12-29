<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\EavAttributes\Model\CategoryForm;
use Magento\Catalog\Model\Category\Attribute\Backend\Image;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend;
use Magento\Eav\Model\Entity\Attribute\Backend\DefaultBackend;
use Magento\Eav\Model\Entity\Type;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Collection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\UrlInterface;
use Magento\Ui\Config\Data;
use Magento\Ui\Config\DataFactory;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;

/**
 * Tests the section with the attributes that have no field in the form of the categories.
 */
#[AllowMockObjectsWithoutExpectations]
class CategoryFormTest extends TestCase
{
    /**
     * Tests that only visible attributes without a field are added, also if the field is in a container.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testOnlyMissingFields(): void
    {
        $fields = $this->getFields(
            [
                $this->createAttribute('new', 'text'),
                $this->createAttribute('hidden', 'text', ['is_visible' => '0']),
                $this->createAttribute('level', 'text', ['backend_type' => 'static']),
                $this->createAttribute('name', 'text'),
                $this->createAttribute('url_key', 'text'),
                $this->createAttribute('by_plugin', 'text')
            ]
        );

        $this->assertSame(['new'], array_keys($fields));
    }

    /**
     * Tests that the section is not added without missing fields.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testNoSection(): void
    {
        $this->assertSame([], $this->getFields([$this->createAttribute('name', 'text')]));
    }

    /**
     * Tests the input elements of the input types.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testElements(): void
    {
        $fields = $this->getFields(
            [
                $this->createAttribute('area', 'textarea'),
                $this->createAttribute('editor', 'textarea', ['is_wysiwyg_enabled' => '1']),
                $this->createAttribute('switch', 'boolean', ['position' => '4']),
                $this->createAttribute('list', 'multiselect', [], ArrayBackend::class),
                $this->createAttribute('image', 'media_image', [], Image::class),
                // Magento could not save the values of these
                $this->createAttribute('broken_list', 'multiselect'),
                $this->createAttribute('broken_image', 'media_image'),
                $this->createAttribute('unknown', 'gallery')
            ]
        );

        $this->assertSame(
            [
                'area'   => 'textarea',
                'editor' => 'wysiwyg',
                'switch' => 'checkbox',
                'list'   => 'multiselect',
                'image'  => 'imageUploader'
            ],
            array_map(static fn(array $config): mixed => $config[ 'formElement' ], $fields)
        );
        $this->assertSame(50, $fields[ 'switch' ][ 'sortOrder' ]);
        $this->assertSame('Label', $fields[ 'switch' ][ 'label' ]);
        $this->assertArrayNotHasKey('required', $fields[ 'switch' ]);
        $this->assertArrayHasKey('required', $fields[ 'area' ]);
    }

    /**
     * Returns the settings of the added fields.
     *
     * @param Attribute[] $attributes
     *
     * @return array
     * @phpstan-return array<string, array<string, mixed>>
     * @throws LocalizedException
     */
    private function getFields(array $attributes): array
    {
        $collection = $this->createMock(Collection::class);
        $collection->method('getItems')->willReturn($attributes);

        $entityType = $this->createMock(Type::class);
        $entityType->method('getAttributeCollection')->willReturn($collection);
        $entityType->method('getDefaultAttributeSetId')->willReturn('3');

        $eavConfig = $this->createMock(Config::class);
        $eavConfig->method('getEntityType')->willReturn($entityType);

        $uiConfig = $this->createMock(Data::class);
        $uiConfig->method('get')->willReturn(
            [
                'children' => [
                    'general' => ['children' => ['name' => ['children' => []]]],
                    'seo'     => ['children' => ['url_key_group' => ['children' => ['url_key' => []]]]]
                ]
            ]
        );

        $uiConfigFactory = $this->createMock(DataFactory::class);
        $uiConfigFactory->method('create')->willReturn($uiConfig);

        $attributesMeta = [];

        foreach ($attributes as $attribute) {
            $attributesMeta[ (string)$attribute->getAttributeCode() ] = ['label' => 'Label', 'required' => true];
        }

        $categoryForm =
            new CategoryForm($eavConfig, $uiConfigFactory, $this->createMock(UrlInterface::class), new Variables());

        $meta = $categoryForm->addMissingFields(
            ['general' => ['children' => ['by_plugin' => ['arguments' => []]]]],
            $attributesMeta
        );

        $section = $meta[ CategoryForm::FIELDSET ] ?? [];
        $children = is_array($section) ? $section[ 'children' ] ?? [] : [];
        $fields = [];

        foreach (is_array($children) ? $children : [] as $attributeCode => $field) {
            $fields[ (string)$attributeCode ] = $field[ 'arguments' ][ 'data' ][ 'config' ];
        }

        return $fields;
    }

    /**
     * Creates an attribute.
     *
     * @param string $attributeCode
     * @param string $inputType
     * @param array $data
     * @param string $backendClass
     *
     * @return Attribute
     * @phpstan-param array<string, string> $data
     * @phpstan-param class-string<object> $backendClass
     */
    private function createAttribute(
        string $attributeCode,
        string $inputType,
        array $data = [],
        string $backendClass = DefaultBackend::class
    ): Attribute {
        $attribute = $this->createMock(Attribute::class);
        $attribute->method('getAttributeCode')->willReturn($attributeCode);
        $attribute->method('getFrontendInput')->willReturn($inputType);
        $attribute->method('getIsVisible')->willReturn(($data[ 'is_visible' ] ?? '1') === '1');
        $attribute->method('getBackendType')->willReturn($data[ 'backend_type' ] ?? 'varchar');
        $attribute->method('getBackend')->willReturn($this->createMock($backendClass));
        $attribute->method('getData')->willReturnCallback(static fn(string $key): ?string => $data[ $key ] ?? null);

        return $attribute;
    }
}
