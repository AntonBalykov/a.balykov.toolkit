# A.Balykov Toolkit

Modern development toolkit for **1C-Bitrix** with Laravel-inspired API.

`a.balykov.toolkit` is a PHP library designed to simplify Bitrix development by providing clean abstractions over common operations.

## Features

- Infoblocks
- Highload blocks
- Events
- Cache
- Logging
- Developer utilities

The goal of the project is to reduce boilerplate Bitrix code and provide a modern, readable and extensible API.

---

## Requirements

- PHP >= 8.2
- 1C-Bitrix CMS
- Composer
- MySQL 8+

## Installation

### Module installation

Copy the module to:

```text
/local/modules/a.balykov.toolkit/
```

Install the module from the Bitrix admin panel:

```text
Settings
 → Marketplace
 → Installed solutions
 → Install module
```

### Composer

The module uses PSR-4 autoloading.

```json
{
  "autoload": {
    "psr-4": {
      "Balykov\\\\Toolkit\\\\": "lib/"
    }
  }
}
```

After changing namespaces run:

```bash
composer dump-autoload
```

## Project structure

```text
a.balykov.toolkit/
├── install/
│   ├── index.php
│   └── version.php
├── lib/
│   ├── Toolkit.php
│   ├── Iblock/
│   │   ├── IblockManager.php
│   │   └── ElementQuery.php
│   ├── Highload/
│   │   ├── HighloadManager.php
│   │   └── HighloadQuery.php
│   └── Facades/
│       ├── Iblock.php
│       └── Highload.php
└── composer.json
```

## Usage

### Toolkit

```php
use Balykov\Toolkit\Toolkit;

echo Toolkit::version();
```

Result:

```text
0.0.1
```

### Infoblocks

#### Get infoblock

```php
use Balykov\Toolkit\Facades\Iblock;

$catalog = Iblock::getByCode('catalog');
```

#### Get elements

Classic Bitrix:

```php
CIBlockElement::GetList([], ['IBLOCK_ID' => 5]);
```

Toolkit:

```php
$products = Iblock::elements(5)
    ->active()
    ->limit(20)
    ->get();
```

#### Select fields

```php
$products = Iblock::elements(5)
    ->select(['ID', 'NAME', 'CODE'])
    ->get();
```

#### Sorting

```php
$products = Iblock::elements(5)
    ->orderBy('SORT', 'ASC')
    ->get();
```

#### Get first element

```php
$product = Iblock::elements(5)
    ->active()
    ->first();
```

### Highload blocks

Classic Bitrix:

```php
HighloadBlockTable::getList();
compileEntity();
EntityClass::getList();
```

Toolkit:

```php
use Balykov\Toolkit\Facades\Highload;

$brands = Highload::table('BrandReference')->get();
```

#### Select fields

```php
$brands = Highload::table('BrandReference')
    ->select(['ID', 'UF_NAME'])
    ->get();
```

#### Filtering

```php
$brands = Highload::table('BrandReference')
    ->where('UF_ACTIVE', true)
    ->get();
```

#### Limit

```php
$brands = Highload::table('BrandReference')
    ->limit(10)
    ->get();
```

## Architecture

```text
Facade
   |
Manager
   |
Query Builder
   |
Bitrix API / ORM
```

Flow:

```text
Iblock::elements()
        ↓
IblockManager
        ↓
ElementQuery
        ↓
Bitrix API
```

## Design principles

- PSR-12 coding standard
- Strict typing
- SOLID principles
- Separation of responsibility
- Fluent API approach
- Testable architecture

## Roadmap

### Version 0.1 — Core

- Module skeleton
- Composer PSR-4
- Toolkit core class
- IblockManager
- ElementQuery
- Iblock Facade
- HighloadManager
- HighloadQuery
- Highload Facade

### Version 0.2 — Services

- EventManager
- CacheManager
- Logger

### Version 0.3 — Developer Experience

- Service Container
- Configuration system
- Helpers
- Dependency injection

### Version 1.0

- PHPUnit tests
- Documentation website
- Packagist release
- Stable API

## Future API

```php
Event::listen('iblock.OnAfterIBlockElementAdd', function ($event) {
});

Cache::remember('catalog.products', 3600, function () {
});

Logger::info('Product updated');
```

## Motivation

Toolkit replaces repetitive Bitrix code such as:

- Loader::includeModule()
- CIBlockElement::GetList()
- HighloadBlockTable::getList()
- compileEntity()

with a clean, expressive API:

```php
Iblock::elements();
Highload::table();
Event::listen();
```

## Author

**Anton Balykov**  
PHP Developer

## License

MIT
