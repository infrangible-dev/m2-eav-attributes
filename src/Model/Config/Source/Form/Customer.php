<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Model\Config\Source\Form;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\Phrase;

/**
 * The forms that can contain attributes of customers.
 */
class Customer implements OptionSourceInterface
{
    /**
     * Returns the codes and names of the forms.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: Phrase}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'adminhtml_checkout', 'label' => __('Backend Checkout')],
            ['value' => 'adminhtml_customer', 'label' => __('Backend Customer')],
            ['value' => 'customer_account_create', 'label' => __('Frontend Customer Create')],
            ['value' => 'customer_account_edit', 'label' => __('Frontend Customer Edit')]
        ];
    }
}
