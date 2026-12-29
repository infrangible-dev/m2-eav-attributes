<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Attribute;

use Infrangible\Core\Helper\Registry;
use Magento\Backend\Block\Widget\Context;
use Magento\Backend\Block\Widget\Form\Container;
use Magento\Eav\Model\Entity\Attribute;

/**
 * The buttons of the form of an attribute.
 */
class Edit extends Container
{
    /**
     * @param Context $context
     * @param Registry $registryHelper
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected Registry $registryHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Prepares the buttons.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_objectId = 'attribute_id';
        $this->_blockGroup = 'Infrangible_EavAttributes';
        $this->_controller = 'adminhtml_attribute';

        parent::_construct();

        $this->buttonList->remove('save');

        $this->addButton('save', $this->createSaveButton((string)__('Save Attribute'), 'save primary', 'save'), 1);
        $this->addButton(
            'save_and_edit_button',
            $this->createSaveButton((string)__('Save and Continue Edit'), 'save', 'saveAndContinueEdit')
        );

        $attribute = $this->registryHelper->registry('entity_attribute');

        if ($attribute instanceof Attribute && $attribute->getId() && $attribute->getIsUserDefined()) {
            $this->buttonList->update('delete', 'label', (string)__('Delete Attribute'));
        } else {
            $this->buttonList->remove('delete');
        }
    }

    /**
     * Creates a button that sends the form.
     *
     * @param string $label
     * @param string $class
     * @param string $event
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function createSaveButton(string $label, string $class, string $event): array
    {
        return [
            'label'          => $label,
            'class'          => $class,
            'data_attribute' => ['mage-init' => ['button' => ['event' => $event, 'target' => '#edit_form']]]
        ];
    }

    /**
     * Returns the URL that checks the entered data.
     *
     * @return string
     */
    public function getValidationUrl(): string
    {
        return $this->getUrl('*/*/validate', ['_current' => true]);
    }

    /**
     * Returns the URL that saves the attribute.
     *
     * @return string
     */
    public function getSaveUrl(): string
    {
        return $this->getUrl('*/*/save', ['_current' => true, 'back' => null]);
    }
}
