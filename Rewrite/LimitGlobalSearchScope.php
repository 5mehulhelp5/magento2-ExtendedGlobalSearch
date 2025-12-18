<?php
/**
 * Copyright © Avenyra All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Avenyra\ExtendedGlobalSearch\Rewrite;

class LimitGlobalSearchScope extends \Magento\Backend\Controller\Adminhtml\Index\GlobalSearch
{
    public function execute()
    {
        unset($this->_searchModules['customers']);
        unset($this->_searchModules['sales']);
        unset($this->_searchModules['products']);
        unset($this->_searchModules['categories']);
        return parent::execute();
    }
}
