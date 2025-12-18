<?php
/**
 * Copyright © Avenyra All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Avenyra\ExtendedGlobalSearch\Rewrite;

use Avenyra\ExtendedGlobalSearch\Model\Config;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;

/**
 * Extended Global Search Controller
 *
 * Limits global search scope based on admin configuration
 */
class LimitGlobalSearchScope extends \Magento\Backend\Controller\Adminhtml\Index\GlobalSearch
{
    /**
     * @param Context $context
     * @param JsonFactory $resultJsonFactory
     * @param Config $config
     * @param array $searchModules
     */
    public function __construct(
        Context $context,
        JsonFactory $resultJsonFactory,
        private readonly Config $config,
        array $searchModules = []
    ) {
        parent::__construct($context, $resultJsonFactory, $searchModules);
    }

    /**
     * Execute global search with configuration-based filtering
     *
     * @return \Magento\Framework\Controller\Result\Json
     */
    public function execute()
    {
        // Only apply filtering if the module is enabled
        if ($this->config->isEnabled()) {
            $disabledModules = $this->config->getDisabledSearchModules();

            foreach ($disabledModules as $module) {
                unset($this->_searchModules[$module]);
            }
        }

        return parent::execute();
    }
}
