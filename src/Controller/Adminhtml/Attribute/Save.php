<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Attribute;

use Exception;
use Infrangible\BackendWidget\Model\Backend\Session;
use Infrangible\Core\Helper\Registry;
use Infrangible\EavAttributes\Model\AttributeCode;
use Infrangible\EavAttributes\Model\AttributeData;
use Infrangible\EavAttributes\Model\Attributes;
use Infrangible\EavAttributes\Model\AttributeSet;
use Infrangible\EavAttributes\Model\AttributeValidator;
use Infrangible\EavAttributes\Model\CustomerForms;
use InvalidArgumentException;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Catalog\Model\Category;
use Magento\Eav\Model\Entity\Attribute as EavAttribute;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Cache\Type\Translate;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\Serializer\FormData;

/**
 * Saves an attribute.
 */
abstract class Save extends AbstractSave implements HttpPostActionInterface
{
    /** The key of the entered data in the session, if saving failed. */
    public const SESSION_KEY = 'eav_attribute_data';

    /** The key of the code of the attribute that is saved in the registry. */
    public const REGISTRY_KEY = 'infrangible_eav_attributes_saved_code';

    /**
     * @param Context $context
     * @param Attributes $attributes
     * @param AttributeCode $attributeCode
     * @param AttributeValidator $attributeValidator
     * @param FormData $formDataSerializer
     * @param AttributeData $attributeData
     * @param AttributeSet $attributeSet
     * @param CustomerForms $customerForms
     * @param Registry $registryHelper
     * @param Translate $translateCache
     * @param Session $session
     */
    public function __construct(
        Context $context,
        Attributes $attributes,
        AttributeCode $attributeCode,
        AttributeValidator $attributeValidator,
        FormData $formDataSerializer,
        protected AttributeData $attributeData,
        protected AttributeSet $attributeSet,
        protected CustomerForms $customerForms,
        protected Registry $registryHelper,
        protected Translate $translateCache,
        protected Session $session
    ) {
        parent::__construct($context, $attributes, $attributeCode, $attributeValidator, $formDataSerializer);
    }

    /**
     * Saves the attribute, and leads back to the form if this is not possible.
     *
     * @return Redirect
     * @throws LocalizedException
     */
    public function execute(): Redirect
    {
        $attribute = $this->getAttribute();

        if ($attribute === null) {
            $this->messageManager->addErrorMessage((string)__('This attribute no longer exists.'));

            return $this->createRedirect();
        }

        $data = [];

        try {
            $data = $this->getAttributeData();
            $errors = $this->attributeValidator->getErrors($this->getEntityTypeCode(), $attribute, $data);

            if (! $errors) {
                $this->save($attribute, $data);
            }
        } catch (InvalidArgumentException) {
            $errors = [(string)__('The entered options could not be read. Please try again.')];
        } catch (Exception $exception) {
            $errors = [$exception->getMessage()];
        }

        if ($errors) {
            foreach ($errors as $error) {
                $this->messageManager->addErrorMessage($error);
            }

            unset($data[ 'option' ], $data[ 'default' ]);
            $data += ['customer_forms' => []];

            $this->session->setData(self::SESSION_KEY, $data);

            return $this->createRedirect('*/*/edit', ['attribute_id' => $this->getAttributeId() ?: null]);
        }

        $this->messageManager->addSuccessMessage((string)__('You saved the attribute.'));

        return $this->getStringParam('back') ?
            $this->createRedirect('*/*/edit', ['attribute_id' => $attribute->getId()]) : $this->createRedirect();
    }

    /**
     * Saves the entered data in the attribute.
     *
     * @param EavAttribute $attribute
     * @param array $data
     *
     * @return void
     * @throws Exception
     * @phpstan-param array<string, mixed> $data
     */
    protected function save(EavAttribute $attribute, array $data): void
    {
        $attribute->addData($this->attributeData->prepare($attribute, $data));

        if ($this->getEntityTypeCode() !== Category::ENTITY) {
            $this->customerForms->assign($attribute, (array)($data[ 'customer_forms' ] ?? []));
        }

        $this->attributeSet->assign($attribute);

        $this->registryHelper->register(self::REGISTRY_KEY, $attribute->getAttributeCode(), false, true);

        try {
            $this->attributes->save($this->getEntityTypeCode(), $attribute);
        } finally {
            $this->registryHelper->unregister(self::REGISTRY_KEY);
        }

        $this->translateCache->clean();
    }
}
