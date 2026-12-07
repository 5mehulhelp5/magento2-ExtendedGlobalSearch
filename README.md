[![Latest Stable Version](https://poser.pugx.org/avenyra/module-extended-global-search/v)](https://packagist.org/packages/avenyra/module-extended-global-search)
[![Total Downloads](https://poser.pugx.org/avenyra/module-extended-global-search/downloads)](https://packagist.org/packages/avenyra/module-extended-global-search)
[![License](https://poser.pugx.org/avenyra/module-extended-global-search/license)](https://packagist.org/packages/avenyra/module-extended-global-search)

# Avenyra Extended Global Search

A Magento 2 module to manage and limit admin global search entities through configuration.

## Features

- **Configurable Search Scope**: Enable or disable specific entities in Magento Admin Global Search
- **Supported Entities**: Customers, Sales/Orders, Products, Categories, and Configuration
- **Easy Toggle**: Quickly enable or disable search filtering from Admin Configuration

## System Requirements

- **PHP**: 8.1+
- **Magento**: 2.4.5+

## Installation

### Via Composer (Recommended)

```bash
composer require avenyra/module-extended-global-search
php bin/magento module:enable Avenyra_ExtendedGlobalSearch
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento cache:flush
```

## Configuration

1. Navigate to **Stores > Configuration > Avenyra > Extended Global Search**
2. Set **Enable** to **Yes**
3. Select the **Enabled Search Entities** you want included in Admin Global Search
4. Click **Save Config**

## Support

Found a bug or issue? Please <a href="https://github.com/Avenyra/magento2-ExtendedGlobalSearch/issues">open an issue</a> on GitHub.

## Author

**Avenyra Solutions**

## License

This module is licensed under the [MIT License](https://opensource.org/licenses/MIT).
