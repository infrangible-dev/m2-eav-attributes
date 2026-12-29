<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Customer\Attribute;

use Infrangible\EavAttributes\Traits\CustomerAttribute;

/**
 * Checks the entered data of an attribute of customers.
 */
class Validate extends \Infrangible\EavAttributes\Controller\Adminhtml\Attribute\Validate
{
    use CustomerAttribute;
}
