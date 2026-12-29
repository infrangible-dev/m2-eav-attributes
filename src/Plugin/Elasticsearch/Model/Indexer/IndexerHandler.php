<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Plugin\Elasticsearch\Model\Indexer;

use Infrangible\Core\Helper\Registry;
use Infrangible\EavAttributes\Controller\Adminhtml\Attribute\Save;
use Magento\Elasticsearch\Model\Indexer\IndexerHandler as MagentoIndexerHandler;

/**
 * Keeps new attributes of categories out of the search index of the products, for which Magento would create a field.
 */
class IndexerHandler
{
    /**
     * @param Registry $registryHelper
     */
    public function __construct(
        protected Registry $registryHelper
    ) {
    }

    /**
     * Skips the attribute that this module saves; it only saves attributes of categories, customers and addresses.
     *
     * @param MagentoIndexerHandler $subject
     * @param callable $proceed
     * @param array $dimensions
     * @param string $attributeCode
     *
     * @return MagentoIndexerHandler
     * @phpstan-param callable(array<int|string, mixed>, string): MagentoIndexerHandler $proceed
     * @phpstan-param array<int|string, mixed> $dimensions
     */
    public function aroundUpdateIndex(
        MagentoIndexerHandler $subject,
        callable $proceed,
        array $dimensions,
        string $attributeCode
    ): MagentoIndexerHandler {
        return $this->registryHelper->registry(Save::REGISTRY_KEY) === $attributeCode ? $subject :
            $proceed($dimensions, $attributeCode);
    }
}
