<?php
/**
 * Copyright © Avenyra All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Avenyra\ExtendedGlobalSearch\Model;

use Avenyra\ExtendedGlobalSearch\Model\Config\Source\SearchEntities;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Configuration class for Extended Global Search
 */
class Config
{
    private const XML_PATH_ENABLED = 'avenyra_extended_global_search/general/enabled';
    private const XML_PATH_ENABLED_ENTITIES = 'avenyra_extended_global_search/search_entities/enabled_entities';

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * Check if Extended Global Search is enabled
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get enabled search entities
     *
     * @return array
     */
    public function getEnabledEntities(): array
    {
        $value = $this->scopeConfig->getValue(
            self::XML_PATH_ENABLED_ENTITIES,
            ScopeInterface::SCOPE_STORE
        );

        if (empty($value)) {
            return [];
        }

        // Handle comma-separated values from multiselect
        return explode(',', $value);
    }

    /**
     * Check if a specific entity is enabled
     *
     * @param string $entity
     * @return bool
     */
    public function isEntityEnabled(string $entity): bool
    {
        return in_array($entity, $this->getEnabledEntities(), true);
    }

    /**
     * Check if customers search is enabled
     *
     * @return bool
     */
    public function isCustomersSearchEnabled(): bool
    {
        return $this->isEntityEnabled(SearchEntities::ENTITY_CUSTOMERS);
    }

    /**
     * Check if sales/orders search is enabled
     *
     * @return bool
     */
    public function isSalesSearchEnabled(): bool
    {
        return $this->isEntityEnabled(SearchEntities::ENTITY_SALES);
    }

    /**
     * Check if products search is enabled
     *
     * @return bool
     */
    public function isProductsSearchEnabled(): bool
    {
        return $this->isEntityEnabled(SearchEntities::ENTITY_PRODUCTS);
    }

    /**
     * Check if categories search is enabled
     *
     * @return bool
     */
    public function isCategoriesSearchEnabled(): bool
    {
        return $this->isEntityEnabled(SearchEntities::ENTITY_CATEGORIES);
    }

    /**
     * Check if configuration search is enabled
     *
     * @return bool
     */
    public function isConfigSearchEnabled(): bool
    {
        return $this->isEntityEnabled(SearchEntities::ENTITY_CONFIG);
    }

    /**
     * Get list of disabled search modules
     *
     * @return array
     */
    public function getDisabledSearchModules(): array
    {
        $allEntities = [
            SearchEntities::ENTITY_CUSTOMERS,
            SearchEntities::ENTITY_SALES,
            SearchEntities::ENTITY_PRODUCTS,
            SearchEntities::ENTITY_CATEGORIES,
            SearchEntities::ENTITY_CONFIG
        ];

        $enabledEntities = $this->getEnabledEntities();

        // Return entities that are NOT in the enabled list
        return array_diff($allEntities, $enabledEntities);
    }
}

