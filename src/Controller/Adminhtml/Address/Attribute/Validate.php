<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Address\Attribute;

use Infrangible\EavAttributes\Traits\AddressAttribute;

/**
 * Checks the entered data of an attribute of customer addresses.
 */
class Validate extends \Infrangible\EavAttributes\Controller\Adminhtml\Attribute\Validate
{
    use AddressAttribute;
}
