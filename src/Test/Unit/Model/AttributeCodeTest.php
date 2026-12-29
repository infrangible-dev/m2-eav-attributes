<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Test\Unit\Model;

use Infrangible\EavAttributes\Model\AttributeCode;
use Magento\Catalog\Model\Product\Url;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\AbstractEntity;
use Magento\Eav\Model\Entity\Type;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;

/**
 * Tests the codes of attributes.
 */
#[AllowMockObjectsWithoutExpectations]
class AttributeCodeTest extends TestCase
{
    /**
     * Tests codes that are created from labels.
     *
     * @return void
     */
    public function testGenerate(): void
    {
        $attributeCode = $this->createAttributeCode();

        $this->assertSame('shoe_color', $attributeCode->generate('shoe-color'));
        $this->assertSame('attr_3d_view', $attributeCode->generate('3d-view'));
        $this->assertSame('shoe_color', $attributeCode->generate('shoe-color-'));
        $this->assertSame(30, strlen($attributeCode->generate(str_repeat('a', 40))));
        $this->assertMatchesRegularExpression('/^attr_[0-9a-f]{8}$/', $attributeCode->generate(''));
    }

    /**
     * Tests names that Magento needs, and columns of the table.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testIsReserved(): void
    {
        $attributeCode = $this->createAttributeCode();

        $this->assertTrue($attributeCode->isReserved('customer_address', 'extension_attributes'));
        $this->assertTrue($attributeCode->isReserved('customer_address', 'parent_id'));
        $this->assertFalse($attributeCode->isReserved('customer_address', 'floor'));
    }

    /**
     * Creates the object, for a table with the column "parent_id".
     *
     * @return AttributeCode
     */
    private function createAttributeCode(): AttributeCode
    {
        $connection = $this->createMock(AdapterInterface::class);
        $connection->method('tableColumnExists')->willReturnCallback(
            static fn(string $table, string $column): bool => $column === 'parent_id'
        );

        $entity = $this->createMock(AbstractEntity::class);
        $entity->method('getConnection')->willReturn($connection);
        $entity->method('getEntityTable')->willReturn('customer_address_entity');

        $entityType = $this->createMock(Type::class);
        $entityType->method('getEntity')->willReturn($entity);

        $eavConfig = $this->createMock(Config::class);
        $eavConfig->method('getEntityType')->willReturn($entityType);

        $url = $this->createMock(Url::class);
        $url->method('formatUrlKey')->willReturnArgument(0);

        return new AttributeCode($eavConfig, $url);
    }
}
