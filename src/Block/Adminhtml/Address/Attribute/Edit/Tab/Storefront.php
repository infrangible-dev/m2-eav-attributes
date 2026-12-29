<?php /** @noinspection PhpDeprecationInspection Magento's attribute pages use these admin blocks as well */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Block\Adminhtml\Address\Attribute\Edit\Tab;

use Infrangible\BackendWidget\Helper\Form;
use Infrangible\EavAttributes\Block\Adminhtml\Attribute\Edit\Tab\FormsStorefront;
use Infrangible\EavAttributes\Model\Config\Source\Form\Address;
use Magento\Backend\Block\Template\Context;
use Magento\Eav\Block\Adminhtml\Attribute\PropertyLocker;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Phrase;
use Magento\Framework\Registry;

/**
 * The storefront properties of an attribute of customer addresses.
 */
class Storefront extends FormsStorefront
{
    /**
     * @param Context $context
     * @param Registry $registry
     * @param FormFactory $formFactory
     * @param Form $formHelper
     * @param PropertyLocker $propertyLocker
     * @param Address $formSource
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        FormFactory $formFactory,
        Form $formHelper,
        PropertyLocker $propertyLocker,
        protected Address $formSource,
        array $data = []
    ) {
        parent::__construct($context, $registry, $formFactory, $formHelper, $propertyLocker, $data);
    }

    /**
     * Returns the forms that can contain the attribute.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: Phrase}>
     */
    protected function getFormOptions(): array
    {
        return $this->formSource->toOptionArray();
    }
}
