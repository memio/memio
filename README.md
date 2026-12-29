# Memio

Memio is a library, it allows you to describe PHP code by building "Model" classes
(e.g. `new Method('__construct')`) and then to generate it using a `PrettyPrinter`!

> **Note**: The actual generation logic is held in [Twig templates](http://twig.sensiolabs.org/).
> If the coding style provided doesn't appeal to you, you can overwrite those templates easily.

## Installation

Install using [Composer](https://getcomposer.org/download):

```console
$ composer require memio/memio:^4.4
```

On an older PHP version, install an older Memio:

| Memio    | PHP              |
|----------|------------------|
| `^4.4`   | `^8.4`           |
| `~4.3.0` | `^8.3`           |
| `~4.2.0` | `^8.2`           |
| `~4.1.0` | `^8.1`           |
| `~4.0.0` | `^8.0`           |
| `^3.0`   | `^7.2 \|\| ^8.0` |

## Full example

We're going to generate a class with a constructor and two readonly properties:

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Memio\Memio\Config\Build;
use Memio\Model\File;
use Memio\Model\Objekt;
use Memio\Model\Method;
use Memio\Model\Argument;

// Describe the code you want to generate using "Models"
$file = (new File('src/Vendor/Project/MyService.php'))
    ->setStructure(
        (new Objekt('Vendor\Project\MyService'))
            ->addMethod(
                (new Method('__construct'))
                    ->addArgument((new Argument('DateTimeImmutable', 'createdAt'))->makePrivate()->makeReadonly())
                    ->addArgument((new Argument('string', 'filename'))->makePrivate()->makeReadonly())
            )
    )
;

// Generate the code and display in the console
$prettyPrinter = Build::prettyPrinter();
$generatedCode = $prettyPrinter->generateCode($file);
echo $generatedCode;

// Or display it in a browser
// echo '<pre>'.htmlspecialchars($prettyPrinter->generateCode($file)).'</pre>';
```

With this simple example, we get the following output:

```php
<?php

declare(strict_types=1);

namespace Vendor\Project;

class MyService
{
    public function __construct(
        private readonly DateTimeImmutable $createdAt,
        private readonly string $filename,
    ) {
    }
}
```

## Want to know more?

Memio can be quite powerful, discover how by reading the docs:

* [Model Tutorial](doc/01-model-tutorial.md)
* [PHPdoc Tutorial](doc/02-phpdoc-tutorial.md)
* [Validation Tutorial](doc/03-validation-tutorial.md)
* [Examples](doc/04-examples.md)
* [Templates](doc/05-templates.md)
* [Packages](doc/06-packages.md)

You can see the current and past versions using one of the following:

* the `git tag` command
* the [releases page on Github](https://github.com/memio/memio/releases)
* the file listing the [changes between versions](CHANGELOG.md)

And finally some meta documentation:

* [copyright and MIT license](LICENSE)
* [versioning and branching models](VERSIONING.md)
* [contribution instructions](CONTRIBUTING.md)

## Roadmap

* commands (e.g. add use statement, add PHPdoc, injecting dependency, etc)
* parsing existing code (using [nikic](http://nikic.github.io/aboutMe.html)'s [PHP-Parser](https://github.com/nikic/PHP-Parser))
