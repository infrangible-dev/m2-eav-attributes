<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Attribute;

use Infrangible\EavAttributes\Controller\Adminhtml\Attribute;
use Infrangible\EavAttributes\Model\AttributeCode;
use Infrangible\EavAttributes\Model\Attributes;
use Infrangible\EavAttributes\Model\AttributeValidator;
use InvalidArgumentException;
use Magento\Backend\App\Action\Context;
use Magento\Eav\Model\Entity\Attribute as EavAttribute;
use Magento\Framework\App\Request\Http;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\Serializer\FormData;

/**
 * The base of the actions that work with the entered data of an attribute.
 */
abstract class AbstractSave extends Attribute
{
    /**
     * @param Context $context
     * @param Attributes $attributes
     * @param AttributeCode $attributeCode
     * @param AttributeValidator $attributeValidator
     * @param FormData $formDataSerializer
     */
    public function __construct(
        Context $context,
        protected Attributes $attributes,
        protected AttributeCode $attributeCode,
        protected AttributeValidator $attributeValidator,
        protected FormData $formDataSerializer
    ) {
        parent::__construct($context);
    }

    /**
     * Returns the attribute of the request or a new one, or null if it does not exist.
     *
     * @return EavAttribute|null
     * @throws LocalizedException
     */
    protected function getAttribute(): ?EavAttribute
    {
        $attributeId = $this->getAttributeId();

        return $attributeId ? $this->attributes->load($this->getEntityTypeCode(), $attributeId) :
            $this->attributes->create($this->getEntityTypeCode());
    }

    /**
     * Returns the entered data. The options are sent as one value, because PHP limits the number of values.
     *
     * @return array
     * @throws InvalidArgumentException
     * @phpstan-return array<string, mixed>
     */
    protected function getAttributeData(): array
    {
        $request = $this->getRequest();

        $data = array_replace_recursive(
            $request instanceof Http ? (array)$request->getPostValue() : [],
            $this->formDataSerializer->unserialize($this->getStringParam('serialized_options') ?: '[]')
        );

        // an attribute has only the models that Magento assigns to its input type
        unset($data[ 'serialized_options' ], $data[ 'form_key' ], $data[ 'backend_model' ], $data[ 'source_model' ]);

        if (empty($data[ 'attribute_code' ])) {
            $label = is_array($data[ 'frontend_label' ] ?? null) ? $data[ 'frontend_label' ][ 0 ] ?? '' : '';

            $data[ 'attribute_code' ] = $this->attributeCode->generate(is_string($label) ? $label : '');
        }

        return $data;
    }
}
