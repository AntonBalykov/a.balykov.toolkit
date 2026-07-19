A.Balykov Toolkit

Modern development toolkit for 1C-Bitrix with Laravel-inspired API.

a.balykov.toolkit is a PHP library designed to simplify Bitrix development by providing clean abstractions over common operations:

Infoblocks
Highload blocks
Events
Cache
Logging
Developer utilities

The goal of the project is to reduce boilerplate Bitrix code and provide a modern, readable and extensible API.

Requirements
PHP >= 8.2
1C-Bitrix CMS
Composer
MySQL 8+
Installation
Module installation

Copy module to:

/local/modules/a.balykov.toolkit/

Install module from Bitrix admin panel:

Settings
→ Marketplace
→ Installed solutions
→ Install module
Composer

The module uses PSR-4 autoloading.

Example:

{
"autoload": {
"psr-4": {
"Balykov\\Toolkit\\": "lib/"
}
}
}

After changing namespaces run:

composer dump-autoload
Project structure
a.balykov.toolkit/

Author

Anton Balykov

PHP Developer

License

MIT