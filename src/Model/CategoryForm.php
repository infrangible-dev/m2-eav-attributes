<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Model;

use FeWeDev\Base\Variables;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Category\Attribute\Backend\Image;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\UrlInterface;
use Magento\Ui\Config\DataFactory;

/**
 * Shows the category attributes that have no field in the form of the categories.
 */
class CategoryForm
{
    /** @var string */
    public const FIELDSET = 'infrangible_eavattributes';

    /**
     * @param Config $eavConfig
     * @param DataFactory $uiConfigFactory
     * @param UrlInterface $url
     * @param Variables $variables
     */
    public function __construct(
        protected Config $eavConfig,
        protected DataFactory $uiConfigFactory,
        protected UrlInterface $url,
        protected Variables $variables
    ) {
    }

    /**
     * Adds a section with the attributes that have no field, if there are any.
     *
     * @param array $meta the changes of the form
     * @param array $attributesMeta attribute code => settings of the field that Magento derives from the attribute
     * @phpstan-param array<string, mixed> $meta
     * @phpstan-param array<string, mixed> $attributesMeta
     *
     * @return array
     * @phpstan-return array<string, mixed>
     * @throws LocalizedException
     */
    public function addMissingFields(array $meta, array $attributesMeta): array
    {
        $existingFields = array_flip([...$this->getFieldNames($this->getFormConfig()), ...$this->getFieldNames($meta)]);

        $fields = [];

        foreach ($this->getAttributes() as $attribute) {
            $attributeCode = (string)$attribute->getAttributeCode();
            $attributeMeta = $attributesMeta[ $attributeCode ] ?? null;

            if (array_key_exists($attributeCode, $existingFields) || ! is_array($attributeMeta)) {
                continue;
            }

            $element = $this->getElement($attribute);

            if ($element !== null) {
                $fields[ $attributeCode ] = $this->getField($attribute, $attributeMeta, $element);
            }
        }

        if ($fields) {
            $meta[ self::FIELDSET ] = [
                'arguments' => [
                    'data' => [
                        'config' => [
                            'componentType' => 'fieldset',
                            'label'         => __('Additional Attributes'),
                            'collapsible'   => true,
                            'dataScope'     => '',
                            'sortOrder'     => 45
                        ]
                    ]
                ],
                'children'  => $fields
            ];
        }

        return $meta;
    }

    /**
     * Returns the visible attributes of the categories. Magento hides its internal ones, for example the path.
     *
     * @return Attribute[]
     * @throws LocalizedException
     */
    private function getAttributes(): array
    {
        $entityType = $this->eavConfig->getEntityType(Category::ENTITY);

        $collection = $entityType->getAttributeCollection();
        $collection->setAttributeSetFilter(
            $this->variables->intValue($entityType->getDefaultAttributeSetId())
        );

        $attributes = [];

        foreach ($collection->getItems() as $attribute) {
            if ($attribute instanceof Attribute && $attribute->getIsVisible() &&
                $attribute->getBackendType() !== 'static') {

                $attributes[] = $attribute;
            }
        }

        return $attributes;
    }

    /**
     * Returns the settings of the field of an attribute.
     *
     * @param Attribute $attribute
     * @param array $attributeMeta
     * @param array $element
     * @phpstan-param array<int|string, mixed> $attributeMeta
     * @phpstan-param array<string, mixed> $element
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    private function getField(Attribute $attribute, array $attributeMeta, array $element): array
    {
        // required switches could not be switched off
        if ($element[ 'formElement' ] === 'checkbox') {
            unset($attributeMeta[ 'validation' ], $attributeMeta[ 'required' ]);
        }

        $config = array_merge(
            $attributeMeta,
            [
                'componentType' => 'field',
                'source'        => 'category',
                'dataScope'     => $attribute->getAttributeCode(),
                'sortOrder'     => ($this->variables->intValue($attribute->getData('position') ?? 0) + 1) * 10,
                '__disableTmpl' => ['label' => true, 'notice' => true, 'default' => true]
            ],
            $element
        );

        return ['arguments' => ['data' => ['config' => $config]]];
    }

    /**
     * Returns the settings of the input element for the type of the attribute.
     *
     * @param Attribute $attribute
     *
     * @return array|null null if the form can not show the attribute, or Magento could not save its value
     * @phpstan-return array<string, mixed>|null
     * @throws LocalizedException
     */
    private function getElement(Attribute $attribute): ?array
    {
        $backend = $attribute->getBackend();

        return match ($attribute->getFrontendInput()) {
            'text', 'price' => ['formElement' => 'input', 'dataType' => 'text'],
            'textarea' => $attribute->getData('is_wysiwyg_enabled') ? $this->getEditor() :
                ['formElement' => 'textarea', 'dataType' => 'text'],
            'boolean' => [
                'formElement' => 'checkbox',
                'dataType'    => 'boolean',
                'prefer'      => 'toggle',
                'valueMap'    => ['true' => '1', 'false' => '0']
            ],
            'select' => ['formElement' => 'select', 'dataType' => 'text'],
            'multiselect' => $backend instanceof ArrayBackend ? ['formElement' => 'multiselect', 'dataType' => 'text'] :
                null,
            'date' => [
                'formElement'       => 'date',
                'dataType'          => 'string',
                'additionalClasses' => ['admin__field-date' => true]
            ],
            'image', 'media_image' => $backend instanceof Image ? $this->getImageUploader() : null,
            default => null
        };
    }

    /**
     * Returns the settings of the editor, the same as for the description of the category.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    private function getEditor(): array
    {
        return [
            'formElement'       => 'wysiwyg',
            'dataType'          => 'text',
            'template'          => 'ui/form/field',
            'wysiwyg'           => true,
            'rows'              => 8,
            'wysiwygConfigData' => [
                'height'         => '100px',
                'add_variables'  => false,
                'add_widgets'    => false,
                'add_images'     => true,
                'add_directives' => true
            ]
        ];
    }

    /**
     * Returns the settings of the upload, the same as for the image of the category.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    private function getImageUploader(): array
    {
        return [
            'formElement'                    => 'imageUploader',
            'dataType'                       => 'string',
            'elementTmpl'                    => 'ui/form/element/uploader/image',
            'previewTmpl'                    => 'Magento_Catalog/image-preview',
            'uploaderConfig'                 => ['url' => $this->url->getUrl('catalog/category_image/upload')],
            'openDialogTitle'                => __('Media Gallery'),
            'initialMediaGalleryOpenSubpath' => 'catalog/category',
            'allowedExtensions'              => 'jpg jpeg gif png',
            'maxFileSize'                    => 4194304
        ];
    }

    /**
     * Returns the configuration of the form from the files of all modules.
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     */
    private function getFormConfig(): array
    {
        $config = $this->uiConfigFactory->create(['componentName' => 'category_form'])->get('category_form');
        $children = is_array($config) ? $config[ 'children' ] ?? [] : [];

        return is_array($children) ? $children : [];
    }

    /**
     * Returns the names of all fields in the components, also of nested ones.
     *
     * @param array $components
     * @phpstan-param array<int|string, mixed> $components
     *
     * @return string[]
     */
    private function getFieldNames(array $components): array
    {
        $names = [];

        foreach ($components as $name => $component) {
            $children = is_array($component) ? $component[ 'children' ] ?? null : null;

            if (is_array($children) && $children) {
                $names = [...$names, ...$this->getFieldNames($children)];
            } else {
                $names[] = (string)$name;
            }
        }

        return $names;
    }
}
