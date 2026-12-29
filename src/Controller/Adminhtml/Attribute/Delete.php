<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Attribute;

use Exception;
use Infrangible\EavAttributes\Controller\Adminhtml\Attribute;
use Infrangible\EavAttributes\Model\Attributes;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Deletes an attribute.
 */
abstract class Delete extends Attribute implements HttpPostActionInterface
{
    /**
     * @param Context $context
     * @param Attributes $attributes
     */
    public function __construct(
        Context $context,
        protected Attributes $attributes
    ) {
        parent::__construct($context);
    }

    /**
     * Deletes the attribute and leads back to the list.
     *
     * @return Redirect
     * @throws LocalizedException
     */
    public function execute(): Redirect
    {
        $attributeId = $this->getAttributeId();
        $attribute = $this->attributes->load($this->getEntityTypeCode(), $attributeId);

        if ($attribute === null) {
            $this->messageManager->addErrorMessage((string)__('We can\'t find an attribute to delete.'));

            return $this->createRedirect();
        }

        try {
            $this->attributes->delete($this->getEntityTypeCode(), $attribute);
        } catch (Exception $exception) {
            $this->messageManager->addErrorMessage($exception->getMessage());

            return $this->createRedirect('*/*/edit', ['attribute_id' => $attributeId]);
        }

        $this->messageManager->addSuccessMessage((string)__('You deleted the attribute.'));

        return $this->createRedirect();
    }
}
