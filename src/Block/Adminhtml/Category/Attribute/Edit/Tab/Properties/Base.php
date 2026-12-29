<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Category\Attribute\Edit\Tab\Properties;

use Magento\Framework\Phrase;

/**
 * The first fields of the form of a category attribute.
 */
class Base extends \Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit\Tab\Properties\Base
{
    /**
     * Returns the input types that only products and categories have.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: Phrase}>
     */
    protected function getAdditionalInputTypes(): array
    {
        $inputTypes = [
            ['value' => 'price', 'label' => __('Price')],
            ['value' => 'media_image', 'label' => __('Media Image')]
        ];

        if ($this->getAttributeObject()->getFrontendInput() === 'gallery') {
            $inputTypes[] = ['value' => 'gallery', 'label' => __('Gallery')];
        }

        return $inputTypes;
    }
}
