# Avenyra Extended Global Search

A Magento 2 module that provides configurable control over the admin global search functionality, allowing administrators to enable or disable specific search entities through the admin configuration panel.

## Features

- **Configurable Search Entities**: Control which entities appear in the admin global search via multiselect
- **Admin Configuration Panel**: Easy-to-use multiselect interface in the Magento admin
- **Granular Control**: Select which entities to enable for search:
  - Customers
  - Sales/Orders
  - Products
  - Categories
  - Configuration Settings
- **Default Configuration**: Ships with sensible defaults (only Configuration search enabled)
- **ACL Support**: Proper permission management for configuration access
- **PSR-12 Compliant**: Follows modern PHP coding standards
- **Strict Typing**: Full PHP 8.3+ strict type declarations

## Requirements

- **PHP**: 8.1, 8.2, or 8.3
- **Magento**: 2.4.7+ (MageOS 2.0.*)
- **Dependencies**:
  - `avenyra/module-base`: ^1.0
  - `magento/framework`: *
  - `mage-os/module-backend`: 2.0.*

## Installation

### Via Composer (Recommended)

```bash
composer require avenyra/module-extended-global-search
php bin/magento module:enable Avenyra_Base Avenyra_ExtendedGlobalSearch
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy
php bin/magento cache:flush
```

### Manual Installation

1. Create directory structure: `app/code/Avenyra/ExtendedGlobalSearch`
2. Copy all module files to the directory
3. Run the following commands:

```bash
php bin/magento module:enable Avenyra_Base Avenyra_ExtendedGlobalSearch
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy
php bin/magento cache:flush
```

## Configuration

### Admin Panel

Navigate to: **Stores > Configuration > Avenyra > Extended Global Search**

#### General Settings

- **Enable Extended Global Search**: Master switch to enable/disable the module functionality

#### Search Entities

- **Enabled Search Entities**: Multiselect field to choose which entities should be available in the admin global search
  - Select one or more entities from the list
  - Hold Ctrl/Cmd to select multiple options
  - Available options:
    - Customers
    - Sales/Orders
    - Products
    - Categories
    - Configuration
  - Default: Only "Configuration" is selected

### Default Configuration

By default, the module is configured to:
- Enable the Extended Global Search functionality
- Enable only "Configuration" entity in the multiselect
- All other entities (Customers, Sales, Products, Categories) are not selected

This provides a focused search experience for configuration management.

## How It Works

The module extends the core Magento global search controller (`Magento\Backend\Controller\Adminhtml\Index\GlobalSearch`) through a preference in `di.xml`. 

When a global search is performed:

1. The module checks if it's enabled via configuration
2. Reads the configuration to determine which search entities are disabled
3. Removes disabled entities from the search modules array
4. Executes the parent search functionality with the filtered modules

## Module Structure

```
app/code/Avenyra/ExtendedGlobalSearch/
├── Model/
│   ├── Config.php                          # Configuration helper class
│   └── Config/
│       └── Source/
│           └── SearchEntities.php          # Source model for multiselect options
├── Rewrite/
│   └── LimitGlobalSearchScope.php          # Extended global search controller
├── etc/
│   ├── acl.xml                             # ACL permissions
│   ├── config.xml                          # Default configuration values
│   ├── di.xml                              # Dependency injection configuration
│   ├── module.xml                          # Module declaration
│   └── adminhtml/
│       └── system.xml                      # Admin configuration fields
├── composer.json                           # Composer package definition
├── registration.php                        # Module registration
└── README.md                               # This file
```

## Technical Details

### Configuration Paths

- `avenyra_extended_global_search/general/enabled` - Master enable/disable
- `avenyra_extended_global_search/search_entities/enabled_entities` - Comma-separated list of enabled entities (multiselect value)

### ACL Resources

- `Avenyra_ExtendedGlobalSearch::config` - Access to module configuration

### Dependency Injection

The module uses a preference to override the core global search controller:

```xml
<preference for="Magento\Backend\Controller\Adminhtml\Index\GlobalSearch" 
            type="Avenyra\ExtendedGlobalSearch\Rewrite\LimitGlobalSearchScope"/>
```

## Permissions

To access the module configuration, admin users need the following ACL permission:
- **Avenyra_ExtendedGlobalSearch::config**

This can be assigned through: **System > Permissions > User Roles**

## Compatibility

- **Magento Open Source**: 2.4.7+
- **MageOS**: 2.0+
- **PHP**: 8.1, 8.2, 8.3
- **Composer**: 2.x

## Uninstallation

```bash
php bin/magento module:disable Avenyra_ExtendedGlobalSearch
php bin/magento setup:upgrade
composer remove avenyra/module-extended-global-search
php bin/magento cache:flush
```

## Support

For issues, questions, or contributions, please visit the GitHub repository.

## License

This module is licensed under the MIT License. See the LICENSE file for details.

## Author

**Avenyra**

## Changelog

### Version 1.0.0
- Initial release
- Configurable global search entities via multiselect
- Admin configuration panel with user-friendly multiselect interface
- ACL support
- Default configuration with config-only search enabled
- Full PHP 8.3+ compatibility
- PSR-12 compliant code
- Source model for entity options

