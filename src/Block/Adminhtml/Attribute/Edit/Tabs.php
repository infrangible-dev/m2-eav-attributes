<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit;

use Exception;

/**
 * The tabs of the form of an attribute.
 */
class Tabs extends \Magento\Backend\Block\Widget\Tabs
{
    /**
     * Sets the title and the form of the tabs.
     *
     * @return void
     */
    protected function _construct(): void
    {
        parent::_construct();

        $this->setData('id', 'attribute_tabs');
        $this->setDestElementId('edit_form');
        $this->setData('title', __('Attribute Information'));
    }

    /**
     * Adds the tabs.
     *
     * @return $this
     * @throws Exception
     */
    protected function _beforeToHtml(): static
    {
        $tabs = [
            'properties' => __('Properties'),
            'labels'     => __('Manage Labels'),
            'storefront' => __('Storefront Properties')
        ];

        foreach ($tabs as $tabId => $label) {
            $this->addTab(
                $tabId,
                [
                    'label'   => $label,
                    'title'   => $label,
                    'content' => $this->getChildHtml($tabId),
                    'active'  => $tabId === 'properties'
                ]
            );
        }

        parent::_beforeToHtml();

        return $this;
    }
}
