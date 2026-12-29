<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Attribute;

use Infrangible\BackendWidget\Model\Backend\Session;
use Infrangible\Core\Helper\Registry;
use Infrangible\EavAttributes\Controller\Adminhtml\Attribute;
use Infrangible\EavAttributes\Model\AttributeData;
use Infrangible\EavAttributes\Model\Attributes;
use Infrangible\EavAttributes\Model\CustomerForms;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Page;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Shows the form of an attribute.
 */
abstract class Edit extends Attribute implements HttpGetActionInterface
{
    /**
     * @param Context $context
     * @param Attributes $attributes
     * @param AttributeData $attributeData
     * @param CustomerForms $customerForms
     * @param Registry $registryHelper
     * @param Session $session
     */
    public function __construct(
        Context $context,
        protected Attributes $attributes,
        protected AttributeData $attributeData,
        protected CustomerForms $customerForms,
        protected Registry $registryHelper,
        protected Session $session
    ) {
        parent::__construct($context);
    }

    /**
     * Creates the page, or leads back to the list if the attribute does not exist.
     *
     * @return Page|Redirect
     * @throws LocalizedException
     */
    public function execute(): Page|Redirect
    {
        $attributeId = $this->getAttributeId();

        $attribute = $attributeId ? $this->attributes->load($this->getEntityTypeCode(), $attributeId) :
            $this->attributes->create($this->getEntityTypeCode());

        if ($attribute === null) {
            $this->messageManager->addErrorMessage((string)__('This attribute no longer exists.'));

            return $this->createRedirect();
        }

        $attribute->setData('customer_forms', $this->customerForms->getFormCodes($attribute));

        // the entered data, if saving failed
        $data = $this->session->getData(Save::SESSION_KEY, true);

        if (is_array($data)) {
            $attribute->addData($data);
        }

        $attribute->setFrontendInput((string)$this->attributeData->getPresentationInputType($attribute));

        $this->registryHelper->register('entity_attribute', $attribute, true);

        return $this->createPage($attributeId ? (string)$attribute->getName() : (string)__('New Attribute'));
    }
}
