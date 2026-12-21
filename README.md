# Attribute Manipulation

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/attribute-manipulation.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-manipulation)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/attribute-manipulation.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-manipulation)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/attribute-manipulation/php.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-manipulation)
[![Laravel](https://img.shields.io/badge/laravel-6%20%E2%80%93%2013-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/attribute-manipulation/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/attribute-manipulation/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/attribute-manipulation.svg?style=flat-square)](LICENSE)

Let several traits change how an Eloquent model **reads and writes its attributes**, without fighting over `getAttribute()` and `setAttribute()`.

PHP only lets one trait define a method. If two traits both override `setAttribute()`, your model won't compile. This package gives every trait a place to register a small callback instead, and runs them all in order.

It powers [larapack/attribute-encryption](https://github.com/larapack/attribute-encryption) and [larapack/attribute-hashing](https://github.com/larapack/attribute-hashing).

## Installation

```bash
composer require larapack/attribute-manipulation
```

## Writing a trait

Register your callbacks in the trait's `boot` method. Each callback receives the model, the attribute name and the value, and returns the new value.

```php
namespace App\Models\Concerns;

use Larapack\AttributeManipulation\Manipulateable;
use LogicException;

trait Uppercases
{
    public static function bootUppercases()
    {
        if (! in_array(Manipulateable::class, class_uses_recursive(static::class), true)) {
            throw new LogicException(static::class.' must use '.Manipulateable::class.' to use Uppercases.');
        }

        // Runs when an attribute is set: $model->name = 'taylor'
        static::addSetterManipulator(function ($model, $key, $value) {
            $attributes = property_exists($model, 'uppercase') ? $model->uppercase : [];

            return in_array($key, $attributes, true) ? strtoupper($value) : $value;
        });

        // Runs when an attribute is read: echo $model->name
        static::addGetterManipulator(function ($model, $key, $value) {
            return $value;
        });
    }
}
```

## Using it on a model

```php
use App\Models\Concerns\Uppercases;
use Illuminate\Database\Eloquent\Model;
use Larapack\AttributeManipulation\Manipulateable;

class User extends Model
{
    use Manipulateable;
    use Uppercases;

    protected $uppercase = ['name'];
}

$user = new User;
$user->name = 'taylor';

$user->name;                          // "TAYLOR"
$user->getOriginalAttribute('name');  // the stored value, without getter manipulators
$user->setOriginalAttribute('name', 'x'); // set a value, skipping setter manipulators
```

Manipulators run in the order they were added. Each model class keeps its own list, so a child model never runs them twice, and booting a model again (as test suites do) starts from a clean list.

## Compatibility

| larapack/attribute-manipulation | Laravel | PHP |
|---|---|---|
| 1.1.x | 6 – 13 | 7.2 – 8.5 |
| 1.0.0 | 5.x | 5.5+ |

> **Tip:** on Laravel 9 and newer, a single model can often use [attribute casts](https://laravel.com/docs/eloquent-mutators#attribute-casting) or [`Attribute` accessors and mutators](https://laravel.com/docs/eloquent-mutators#accessors-and-mutators) instead. This package is for reusable traits that need to work together.

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.
