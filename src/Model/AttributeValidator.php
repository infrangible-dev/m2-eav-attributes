<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Model;

use Magento\Eav\Model\Adminhtml\System\Config\Source\Inputtype\ValidatorFactory;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Eav\Model\Validator\Attribute\Code;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Validator\ValidateException;

/**
 * Checks the entered data of an attribute before it is saved.
 */
class AttributeValidator
{
    /** The input types with a list of options. */
    private const INPUT_TYPES_WITH_OPTIONS = ['select', 'multiselect'];

    /**
     * @param Attributes $attributes
     * @param AttributeCode $attributeCode
     * @param Code $codeValidator
     * @param ValidatorFactory $inputTypeValidatorFactory
     */
    public function __construct(
        protected Attributes $attributes,
        protected AttributeCode $attributeCode,
        protected Code $codeValidator,
        protected ValidatorFactory $inputTypeValidatorFactory
    ) {
    }

    /**
     * Checks the data of an attribute and returns the messages about errors.
     *
     * @param string $entityTypeCode
     * @param Attribute $attribute
     * @param array $data
     *
     * @return string[]
     * @throws LocalizedException
     * @throws ValidateException
     * @phpstan-param array<string, mixed> $data
     */
    public function getErrors(string $entityTypeCode, Attribute $attribute, array $data): array
    {
        $errors = $attribute->getId() ? [] :
            $this->getCodeErrors($entityTypeCode, $this->getString($data, 'attribute_code'));

        $inputType = $this->getString($data, 'frontend_input');

        if ($inputType !== '' || ! $attribute->getId()) {
            $inputTypeValidator = $this->inputTypeValidatorFactory->create();

            if (! $inputTypeValidator->isValid($inputType)) {
                array_push($errors, ...array_map('strval', array_values($inputTypeValidator->getMessages())));
            }
        } else {
            $inputType = (string)$attribute->getFrontendInput();
        }

        if (in_array($inputType, self::INPUT_TYPES_WITH_OPTIONS, true) && is_array($data[ 'option' ] ?? null)) {
            array_push($errors, ...$this->getOptionErrors($data[ 'option' ]));
        }

        return $errors;
    }

    /**
     * Checks the code of a new attribute.
     *
     * @param string $entityTypeCode
     * @param string $attributeCode
     *
     * @return string[]
     * @throws LocalizedException
     * @throws ValidateException
     */
    protected function getCodeErrors(string $entityTypeCode, string $attributeCode): array
    {
        if (! $this->codeValidator->isValid($attributeCode)) {
            return array_map('strval', array_values($this->codeValidator->getMessages()));
        }

        if ($this->attributes->exists($entityTypeCode, $attributeCode)) {
            return [(string)__('An attribute with the same code (%1) already exists.', $attributeCode)];
        }

        if ($this->attributeCode->isReserved($entityTypeCode, $attributeCode)) {
            return [(string)__('Code (%1) is a reserved key and cannot be used as attribute code.', $attributeCode)];
        }

        return [];
    }

    /**
     * Checks that the names of the options for the admin are entered and unique.
     *
     * @param array $options
     *
     * @return string[]
     * @phpstan-param array<int|string, mixed> $options
     */
    protected function getOptionErrors(array $options): array
    {
        $deleted = is_array($options[ 'delete' ] ?? null) ? $options[ 'delete' ] : [];
        $names = [];

        foreach (is_array($options[ 'value' ] ?? null) ? $options[ 'value' ] : [] as $optionId => $labels) {
            if (empty($deleted[ $optionId ]) && is_array($labels)) {
                $names[] = trim($this->getString($labels, 0));
            }
        }

        $errors = [];
        $duplicates = array_diff(array_unique(array_diff_key($names, array_unique($names))), ['']);

        if ($duplicates) {
            $errors[] = (string)__('The value of Admin must be unique. (%1)', implode(', ', $duplicates));
        }

        if (in_array('', $names, true)) {
            $errors[] = (string)__("The value of Admin scope can't be empty.");
        }

        return $errors;
    }

    /**
     * Returns a value of the data as string.
     *
     * @param array $data
     * @param int|string $key
     *
     * @return string
     * @phpstan-param array<int|string, mixed> $data
     */
    protected function getString(array $data, int|string $key): string
    {
        $value = $data[ $key ] ?? null;

        return is_scalar($value) ? (string)$value : '';
    }
}
