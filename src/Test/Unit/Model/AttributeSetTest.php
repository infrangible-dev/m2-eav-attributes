<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\EavAttributes\Model\AttributeSet;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Eav\Model\Entity\Type;
use Magento\Eav\Model\ResourceModel\Entity\Attribute as AttributeResource;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set as SetResource;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Tests the attribute set of attributes.
 */
#[AllowMockObjectsWithoutExpectations]
class AttributeSetTest extends TestCase
{
    /**
     * Tests that a new attribute gets the default attribute set and group.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testNewAttribute(): void
    {
        $attribute = $this->createAttribute(null);
        $attribute->expects($this->once())->method('setAttributeSetId')->with(3);
        $attribute->expects($this->once())->method('setData')->with('attribute_group_id', 4);

        $this->assertTrue($this->createAttributeSet(false)->assign($attribute));
    }

    /**
     * Tests that an attribute keeps its attribute set.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testAssignedAttribute(): void
    {
        $attribute = $this->createAttribute(5);
        $attribute->expects($this->never())->method('setAttributeSetId');

        $this->assertFalse($this->createAttributeSet('5')->assign($attribute));
    }

    /**
     * Tests that a saved attribute without attribute set is added.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testAttributeOfVersionOne(): void
    {
        $this->createAttributeSet(false, 1)->add($this->createAttribute(5));
        $this->createAttributeSet('5')->add($this->createAttribute(5));
    }

    /**
     * Creates an attribute.
     *
     * @param int|null $attributeId
     *
     * @return MockObject
     * @phpstan-return Attribute&MockObject
     */
    private function createAttribute(?int $attributeId): MockObject
    {
        $attribute = $this->createMock(Attribute::class);
        $attribute->method('getId')->willReturn($attributeId);
        $attribute->method('getEntityTypeId')->willReturn('3');

        return $attribute;
    }

    /**
     * Creates the object with the result of the search for the attribute in all attribute sets.
     *
     * @param string|bool $assignedAttributeId
     * @param int $numberOfAdditions
     *
     * @return AttributeSet
     */
    private function createAttributeSet(string|bool $assignedAttributeId, int $numberOfAdditions = 0): AttributeSet
    {
        $entityType = $this->createMock(Type::class);
        $entityType->method('getDefaultAttributeSetId')->willReturn('3');

        $eavConfig = $this->createMock(Config::class);
        $eavConfig->method('getEntityType')->willReturn($entityType);

        $setResource = $this->createMock(SetResource::class);
        $setResource->method('getDefaultGroupId')->willReturn('4');

        $select = $this->createMock(Select::class);
        $select->method('from')->willReturnSelf();

        $connection = $this->createMock(AdapterInterface::class);
        $connection->method('select')->willReturn($select);
        $connection->method('fetchOne')->willReturn($assignedAttributeId);

        $attributeResource = $this->createMock(AttributeResource::class);
        $attributeResource->method('getConnection')->willReturn($connection);
        $attributeResource->expects($this->exactly($numberOfAdditions))->method('saveInSetIncluding');

        return new AttributeSet($eavConfig, $setResource, $attributeResource, new Variables());
    }
}
