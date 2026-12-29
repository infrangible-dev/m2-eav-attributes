<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Attribute;

use Infrangible\EavAttributes\Controller\Adminhtml\Attribute;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\BlockInterface;

/**
 * Shows the list of the attributes.
 */
abstract class Index extends Attribute implements HttpGetActionInterface
{
    /**
     * Returns the class of the block with the list.
     *
     * @return string
     * @phpstan-return class-string<BlockInterface>
     */
    abstract protected function getListBlockClass(): string;

    /**
     * Creates the page.
     *
     * @return Page
     */
    public function execute(): Page
    {
        $page = $this->createPage();

        /** @var AbstractBlock $block */
        $block = $page->getLayout()->createBlock($this->getListBlockClass());

        $page->addContent($block);

        return $page;
    }
}
