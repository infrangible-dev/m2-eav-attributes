<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml;

use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Page;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Phrase;

/**
 * The base of all pages and actions of the attributes.
 */
abstract class Attribute extends Action
{
    /** The permission, which is the one of Magento for product attributes. */
    public const ADMIN_RESOURCE = 'Magento_Catalog::attributes_attributes';

    /**
     * Returns the code of the entity type.
     *
     * @return string
     */
    abstract protected function getEntityTypeCode(): string;

    /**
     * Returns the ID of the entry in the menu.
     *
     * @return string
     */
    abstract protected function getMenuId(): string;

    /**
     * Returns the title of the list.
     *
     * @return Phrase
     */
    abstract protected function getListTitle(): Phrase;

    /**
     * Returns a parameter of the request as string.
     *
     * @param string $name
     *
     * @return string
     */
    protected function getStringParam(string $name): string
    {
        $value = $this->getRequest()->getParam($name);

        return is_scalar($value) ? (string)$value : '';
    }

    /**
     * Returns the ID of the attribute in the request.
     *
     * @return int
     */
    protected function getAttributeId(): int
    {
        return (int)$this->getStringParam('attribute_id');
    }

    /**
     * Creates a page of this module.
     *
     * @param string|null $title
     *
     * @return Page
     */
    protected function createPage(?string $title = null): Page
    {
        /** @var Page $page */
        $page = $this->resultFactory->create(ResultFactory::TYPE_PAGE);

        $page->setActiveMenu($this->getMenuId());

        foreach (array_filter([(string)$this->getListTitle(), $title]) as $breadcrumb) {
            $page->addBreadcrumb($breadcrumb, $breadcrumb);
            $page->getConfig()->getTitle()->prepend($breadcrumb);
        }

        return $page;
    }

    /**
     * Creates a redirect to another page of this module.
     *
     * @param string $path
     * @param array $params
     *
     * @return Redirect
     * @phpstan-param array<string, mixed> $params
     */
    protected function createRedirect(string $path = '*/*/', array $params = []): Redirect
    {
        /** @var Redirect $redirect */
        $redirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        $redirect->setPath($path, $params);

        return $redirect;
    }
}
