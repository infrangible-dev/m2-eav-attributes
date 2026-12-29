<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit;

use Magento\Backend\Block\Widget\Form\Generic;
use Magento\Framework\Exception\LocalizedException;

/**
 * The form of an attribute, which contains the fields of all tabs.
 */
class Form extends Generic
{
    /**
     * Creates the form.
     *
     * @return $this
     * @throws LocalizedException
     */
    protected function _prepareForm(): static
    {
        $form = $this->_formFactory->create(
            ['data' => ['id' => 'edit_form', 'action' => $this->getData('action'), 'method' => 'post']]
        );

        $form->setData('use_container', true);

        $this->setForm($form);

        parent::_prepareForm();

        return $this;
    }
}
