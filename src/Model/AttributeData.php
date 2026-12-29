<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Model;

use Magento\Catalog\Model\Category\Attribute\Backend\Image;
use Magento\Catalog\Helper\Product;
use Magento\Catalog\Model\Product\Attribute\Frontend\Inputtype\Presentation;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute as CategoryAttribute;
use Magento\Eav\Model\Entity\Attribute;

/**
 * Converts the data of the form into the data of the attribute.
 */
class AttributeData
{
    /**
     * @param Presentation $presentation
     * @param Product $productHelper
     */
    public function __construct(
        protected Presentation $presentation,
        protected Product $productHelper
    ) {
    }

    /**
     * Returns the data to save.
     *
     * @param Attribute $attribute
     * @param array $data
     *
     * @return array
     * @phpstan-param array<string, mixed> $data
     * @phpstan-return array<string, mixed>
     */
    public function prepare(Attribute $attribute, array $data): array
    {
        $isCategoryAttribute = $attribute instanceof CategoryAttribute;
        $wysiwygEnabled = $data[ 'is_wysiwyg_enabled' ] ?? null;

        if ($isCategoryAttribute) {
            $isTextarea = ($data[ 'frontend_input' ] ?? null) === 'textarea';
            $data = $this->presentation->convertPresentationDataToInputType($data);

            // Magento always switches off the editor of text areas
            if ($isTextarea && $wysiwygEnabled !== null) {
                $data[ 'is_wysiwyg_enabled' ] = $wysiwygEnabled;
            }
        }

        $inputType = $data[ 'frontend_input' ] ?? $attribute->getFrontendInput();
        $inputType = is_string($inputType) ? $inputType : '';

        $data[ 'frontend_input' ] = $inputType;

        if ($attribute->getId()) {
            unset($data[ 'attribute_code' ]);
        } else {
            $data[ 'source_model' ] = $this->productHelper->getAttributeSourceModelByInputType($inputType);
            $data[ 'backend_model' ] = $this->productHelper->getAttributeBackendModelByInputType($inputType);

            if ($isCategoryAttribute && $inputType === 'media_image') {
                $data[ 'backend_model' ] = Image::class;
            }

            $data[ 'backend_type' ] = $attribute->getBackendTypeByInput($inputType);
            $data[ 'is_user_defined' ] = 1;
        }

        $defaultValueField = $attribute->getDefaultValueByInput($inputType);

        if ($defaultValueField && array_key_exists($defaultValueField, $data)) {
            $data[ 'default_value' ] = $data[ $defaultValueField ];
        }

        if ($attribute->getId() && $attribute->getBackendType() === 'static' && ! $attribute->getIsUserDefined()) {
            $data[ 'frontend_class' ] = $attribute->getFrontendClass();
        }

        unset($data[ 'entity_type_id' ]);

        return $data;
    }

    /**
     * Returns the input type that the form shows for an attribute: text areas with an editor are an own type.
     *
     * @param Attribute $attribute
     *
     * @return string|null
     */
    public function getPresentationInputType(Attribute $attribute): ?string
    {
        return $attribute instanceof CategoryAttribute ? $this->presentation->getPresentationInputType($attribute) :
            $attribute->getFrontendInput();
    }
}
