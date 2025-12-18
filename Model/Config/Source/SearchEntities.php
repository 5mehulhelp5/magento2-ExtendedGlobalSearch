<?php
/**
 * Copyright © Avenyra All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Avenyra\ExtendedGlobalSearch\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for search entities multiselect
 */
class SearchEntities implements OptionSourceInterface
{
    /**
     * Entity option values
     */
    public const ENTITY_CUSTOMERS = 'customers';
    public const ENTITY_SALES = 'sales';
    public const ENTITY_PRODUCTS = 'products';
    public const ENTITY_CATEGORIES = 'categories';
    public const ENTITY_CONFIG = 'config';

    /**
     * Get options for multiselect
     *
     * @return array
     */
    public function toOptionArray(): array
    {
        return [
            [
                'value' => self::ENTITY_CUSTOMERS,
                'label' => __('Customers')
            ],
            [
                'value' => self::ENTITY_SALES,
                'label' => __('Sales/Orders')
            ],
            [
                'value' => self::ENTITY_PRODUCTS,
                'label' => __('Products')
            ],
            [
                'value' => self::ENTITY_CATEGORIES,
                'label' => __('Categories')
            ],
            [
                'value' => self::ENTITY_CONFIG,
                'label' => __('Configuration')
            ]
        ];
    }
}

