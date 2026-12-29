<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Test\Unit\Model;

use Infrangible\EavAttributes\Model\AttributeCode;
use Infrangible\EavAttributes\Model\Attributes;
use Infrangible\EavAttributes\Model\AttributeValidator;
use Magento\Eav\Model\Adminhtml\System\Config\Source\Inputtype\Validator;
use Magento\Eav\Model\Adminhtml\System\Config\Source\Inputtype\ValidatorFactory;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Eav\Model\Validator\Attribute\Code;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Validator\ValidateException;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;

/**
 * Tests the checks of entered attributes.
 */
#[AllowMockObjectsWithoutExpectations]
class AttributeValidatorTest extends TestCase
{
    /**
     * Tests the code and the input type of a new attribute.
     *
     * @return void
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function testNewAttribute(): void
    {
        $data = ['attribute_code' => 'floor', 'frontend_input' => 'text'];

        $this->assertSame([], $this->getErrors($data));
        $this->assertCount(1, $this->getErrors(['attribute_code' => 'Not valid'] + $data));
        $this->assertCount(1, $this->getErrors(['attribute_code' => 'existing'] + $data));
        $this->assertCount(1, $this->getErrors(['attribute_code' => 'reserved'] + $data));
        $this->assertCount(1, $this->getErrors(['frontend_input' => 'unknown'] + $data));
        $this->assertCount(1, $this->getErrors(['attribute_code' => 'floor']));
    }

    /**
     * Tests that the code and the input type of a saved attribute are not required.
     *
     * @return void
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function testSavedAttribute(): void
    {
        $this->assertSame([], $this->getErrors(['attribute_code' => 'existing'], 'text'));
    }

    /**
     * Tests duplicates and empty names of options.
     *
     * @return void
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function testOptions(): void
    {
        $this->assertSame([], $this->getErrors($this->createOptions(['Red', 'Blue']), 'select'));
        $this->assertCount(1, $this->getErrors($this->createOptions(['Red', ' Red']), 'select'));
        $this->assertCount(1, $this->getErrors($this->createOptions(['Red', '', '']), 'multiselect'));
        $this->assertCount(2, $this->getErrors($this->createOptions(['Red', 'Red', '']), 'select'));
        $this->assertSame([], $this->getErrors($this->createOptions(['Red', 'Red']), 'text'));
    }

    /**
     * Tests that deleted options are not checked.
     *
     * @return void
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function testDeletedOptions(): void
    {
        $data = $this->createOptions(['Red', 'Red', '']);
        $data[ 'option' ][ 'delete' ] = ['option_1' => '1', 'option_2' => '1'];

        $this->assertSame([], $this->getErrors($data, 'select'));
    }

    /**
     * Creates the data of options with names.
     *
     * @param string[] $names
     *
     * @return array
     * @phpstan-return array{option: array<string, array<string, mixed>>}
     */
    private function createOptions(array $names): array
    {
        $values = [];

        foreach ($names as $key => $name) {
            $values[ 'option_' . $key ] = [$name, ''];
        }

        return ['option' => ['value' => $values, 'delete' => ['option_0' => '']]];
    }

    /**
     * Checks the data of a new attribute, or of a saved one with an input type.
     *
     * @param array $data
     * @param string|null $savedInputType
     *
     * @return string[]
     * @throws LocalizedException
     * @throws ValidateException
     * @phpstan-param array<string, mixed> $data
     */
    private function getErrors(array $data, ?string $savedInputType = null): array
    {
        $attributes = $this->createMock(Attributes::class);
        $attributes->method('exists')->willReturnCallback(
            static fn(string $entityTypeCode, string $attributeCode): bool => $attributeCode === 'existing'
        );

        $attributeCode = $this->createMock(AttributeCode::class);
        $attributeCode->method('isReserved')->willReturnCallback(
            static fn(string $entityTypeCode, string $attributeCode): bool => $attributeCode === 'reserved'
        );

        $codeValidator = $this->createMock(Code::class);
        $codeValidator->method('isValid')->willReturnCallback(
            static fn(string $attributeCode): bool => (bool)preg_match('/^[a-z_]+$/', $attributeCode)
        );
        $codeValidator->method('getMessages')->willReturn(['The code is not valid.']);

        $inputTypeValidator = $this->createMock(Validator::class);
        $inputTypeValidator->method('isValid')->willReturnCallback(
            static fn(string $inputType): bool => in_array($inputType, ['text', 'select', 'multiselect'], true)
        );
        $inputTypeValidator->method('getMessages')->willReturn(['notInArray' => 'The input type is not valid.']);

        $inputTypeValidatorFactory = $this->createMock(ValidatorFactory::class);
        $inputTypeValidatorFactory->method('create')->willReturn($inputTypeValidator);

        $attribute = $this->createMock(Attribute::class);
        $attribute->method('getId')->willReturn($savedInputType === null ? null : 5);
        $attribute->method('getFrontendInput')->willReturn($savedInputType);

        $attributeValidator =
            new AttributeValidator($attributes, $attributeCode, $codeValidator, $inputTypeValidatorFactory);

        return $attributeValidator->getErrors('customer', $attribute, $data);
    }
}
