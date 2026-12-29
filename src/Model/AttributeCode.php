<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Model;

use Magento\Catalog\Model\Product\Url;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\AbstractEntity;
use Magento\Framework\Exception\LocalizedException;

/**
 * Creates attribute codes from labels, and knows the codes that Magento needs itself.
 */
class AttributeCode
{
    /** Names that Magento uses in the data of entities, besides the columns of their tables. */
    private const RESERVED_CODES = [
        'addresses',
        'attribute_set_id',
        'children',
        'custom_attributes',
        'customer_id',
        'entity_type_id',
        'extension_attributes',
        'id',
        'store_id'
    ];

    /**
     * @param Config $eavConfig
     * @param Url $url
     */
    public function __construct(
        protected Config $eavConfig,
        protected Url $url
    ) {
    }

    /**
     * Creates the code from the default label of an attribute.
     *
     * @param string $label
     *
     * @return string
     */
    public function generate(string $label): string
    {
        $code = trim(
            substr((string)preg_replace('/[^a-z_0-9]/', '_', $this->url->formatUrlKey($label)), 0, 30),
            '_'
        );

        if ($code === '') {
            return 'attr_' . substr(hash('sha256', $label . microtime()), 0, 8);
        }

        return preg_match('/^[a-z][a-z_0-9]{0,29}$/', $code) ? $code : 'attr_' . $code;
    }

    /**
     * Checks if Magento needs a code itself.
     *
     * The values of an attribute with the name of a column in the table of the entity would be mixed up with the ones
     * of the column.
     *
     * @param string $entityTypeCode
     * @param string $attributeCode
     *
     * @return bool
     * @throws LocalizedException
     */
    public function isReserved(string $entityTypeCode, string $attributeCode): bool
    {
        if (in_array($attributeCode, self::RESERVED_CODES, true)) {
            return true;
        }

        $resource = $this->eavConfig->getEntityType($entityTypeCode)->getEntity();

        return $resource instanceof AbstractEntity &&
            $resource->getConnection()->tableColumnExists((string)$resource->getEntityTable(), $attributeCode);
    }
}
