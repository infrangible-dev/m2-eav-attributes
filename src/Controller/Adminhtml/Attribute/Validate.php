<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Attribute;

use InvalidArgumentException;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Validator\ValidateException;

/**
 * Checks the entered data of an attribute, before the form is sent.
 */
abstract class Validate extends AbstractSave implements HttpGetActionInterface, HttpPostActionInterface
{
    /**
     * Returns the first error, if there is one.
     *
     * @return Json
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function execute(): Json
    {
        $attribute = $this->getAttribute();

        try {
            $errors = $attribute === null ? [(string)__('This attribute no longer exists.')] :
                $this->attributeValidator->getErrors(
                    $this->getEntityTypeCode(),
                    $attribute,
                    $this->getAttributeData()
                );
        } catch (InvalidArgumentException) {
            $errors = [(string)__('The entered options could not be read. Please try again.')];
        }

        /** @var Json $json */
        $json = $this->resultFactory->create(ResultFactory::TYPE_JSON);

        return $json->setData($errors ? ['error' => true, 'message' => reset($errors)] : ['error' => false]);
    }
}
