<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Test\Unit\Plugin\Elasticsearch\Model\Indexer;

use Infrangible\Core\Helper\Registry;
use Infrangible\EavAttributes\Plugin\Elasticsearch\Model\Indexer\IndexerHandler;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;

/**
 * Tests that only attributes of this module are kept out of the search index.
 */
#[AllowMockObjectsWithoutExpectations]
class IndexerHandlerTest extends TestCase
{
    /**
     * Tests the saved attribute and another one.
     *
     * @return void
     */
    public function testUpdateIndex(): void
    {
        $registryHelper = $this->createMock(Registry::class);
        $registryHelper->method('registry')->willReturn('category_color');

        $indexerHandler = $this->createMock(\Magento\Elasticsearch\Model\Indexer\IndexerHandler::class);
        $updated = [];

        $proceed = static function (array $dimensions, string $attributeCode) use ($indexerHandler, &$updated) {
            $updated[] = $attributeCode;

            return $indexerHandler;
        };

        $plugin = new IndexerHandler($registryHelper);
        $plugin->aroundUpdateIndex($indexerHandler, $proceed, [], 'category_color');
        $plugin->aroundUpdateIndex($indexerHandler, $proceed, [], 'color');

        $this->assertSame(['color'], $updated);
    }
}
