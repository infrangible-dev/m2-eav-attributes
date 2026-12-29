<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Category\Attribute;

use Infrangible\EavAttributes\Block\Adminhtml\Category\Attribute;
use Infrangible\EavAttributes\Traits\CategoryAttribute;
use Magento\Framework\View\Element\BlockInterface;

/**
 * Shows the list of the attributes of categories.
 */
class Index extends \Infrangible\EavAttributes\Controller\Adminhtml\Attribute\Index
{
    use CategoryAttribute;

    /**
     * Returns the class of the block with the list.
     *
     * @return string
     * @phpstan-return class-string<BlockInterface>
     */
    protected function getListBlockClass(): string
    {
        return Attribute::class;
    }
}
