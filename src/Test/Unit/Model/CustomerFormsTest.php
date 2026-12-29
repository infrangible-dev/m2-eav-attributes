<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Test\Unit\Model;

use Infrangible\EavAttributes\Model\Config\Source\Form\Address;
use Infrangible\EavAttributes\Model\Config\Source\Form\Customer;
use Infrangible\EavAttributes\Model\CustomerForms;
use Magento\Customer\Model\ResourceModel\Attribute as CustomerAttributeResource;
use Magento\Eav\Model\Entity\Attribute;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;

/**
 * Tests the forms of an attribute.
 */
#[AllowMockObjectsWithoutExpectations]
class CustomerFormsTest extends TestCase
{
    /**
     * Tests selected and deselected forms, and that forms of other extensions stay assigned.
     *
     * @return void
     */
    public function testAssign(): void
    {
        $savedForms = ['customer_account_edit', 'other_extension'];

        $this->assertSame(
            ['other_extension', 'adminhtml_customer'],
            $this->assign(5, $savedForms, ['adminhtml_customer', 'unknown'])
        );
        $this->assertSame(['other_extension'], $this->assign(5, $savedForms, []));
    }

    /**
     * Tests an attribute that is not saved yet.
     *
     * @return void
     */
    public function testNewAttribute(): void
    {
        $this->assertSame(['customer_address_edit'], $this->assign(null, ['ignored'], ['customer_address_edit']));
    }

    /**
     * Assigns forms to an attribute and returns the ones that are saved.
     *
     * @param int|null $attributeId
     * @param string[] $savedFormCodes
     * @param string[] $selectedFormCodes
     *
     * @return mixed
     */
    private function assign(?int $attributeId, array $savedFormCodes, array $selectedFormCodes): mixed
    {
        $attributeResource = $this->createMock(CustomerAttributeResource::class);
        $attributeResource->method('getUsedInForms')->willReturn($savedFormCodes);

        $formCodes = null;

        $attribute = $this->createMock(Attribute::class);
        $attribute->method('getId')->willReturn($attributeId);
        $attribute->method('setData')->willReturnCallback(
            static function (string $key, mixed $value) use (&$formCodes, $attribute): Attribute {
                $formCodes = $key === 'used_in_forms' ? $value : null;

                return $attribute;
            }
        );

        $customerForms = new CustomerForms($attributeResource, new Customer(), new Address());
        $customerForms->assign($attribute, $selectedFormCodes);

        return $formCodes;
    }
}
