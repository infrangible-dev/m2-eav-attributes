<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\EavAttributes\Controller\Adminhtml\Category\Attribute;

use Infrangible\EavAttributes\Traits\CategoryAttribute;

/**
 * Shows the form for a new attribute of categories.
 */
class NewAction extends \Infrangible\EavAttributes\Controller\Adminhtml\Attribute\NewAction
{
    use CategoryAttribute;
}
