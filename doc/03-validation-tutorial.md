# Validation Tutorial

Memio provides a `Validator` component that allows us to define Model constraints.
It also provides a `Linter` package, which is a collection of constraints that aims
at checking syntax errors and the like:

* Collection cannot have name duplicates
* Constant cannot be both final and private
* Concrete Object Methods cannot be abstract
* Contract Constants can only be public
* Contract Methods can only be public
* Contract Methods cannot be final
* Contract Methods cannot be static
* Contract Methods cannot have a body
* Contract Properties can only be public, must have hooks, cannot be final
* Contract Property hooks cannot have a body
* Enum backing type can only be int or string
* Enum Case values must match the backing type
* Enum cannot have methods reserved by PHP (e.g. `__construct`, `cases`)
* Enum Methods cannot be abstract
* Enum cannot use a trait that has properties
* Intersection type can only have objects
* Method cannot be abstract and have a body
* Method cannot be both abstract and final
* Method cannot be both abstract and private (except in traits)
* Method cannot be both abstract and static (except in traits)
* Mixin cannot be used twice
* Mixin cannot use itself
* Object Argument can only default to null, a new object, an enum case or a constant
* Only Arguments can be callable (Constants, Properties and promoted Arguments cannot)
* Only constructor can have promoted Arguments
* Property can only have one `get` and one `set` hook
* Property cannot be both final and private
* Property with a set visibility must have a type
* Property with hooks cannot be readonly, nor static
* Property with hooks that don't use its value cannot have a default value,
  nor a set visibility if it only has a `get` hook
* Readonly Argument must have a type
* Readonly Object can only extend a readonly Object (and the other way around)
* Readonly Object can only use traits with readonly properties
* Readonly Object Properties cannot have hooks
* Readonly Object Properties cannot be static
* Readonly Object Properties cannot have a default value
* Readonly Object Properties must have a type
* Readonly Property cannot be static
* Readonly Property cannot have a default value
* Readonly Property must have a type
* Set visibility cannot be wider than the visibility (e.g. `private public(set)`)
* Static Property cannot have a set visibility
* Type cannot be redundant (e.g. `bool|true`, `?mixed`)
* Types `never`, `static` and `void` can only be used as return types
  (except `static`, which Constants can also have)

Here's how to use the linter:

```php
use Memio\Memio\Config\Build;
use Memio\Model\Method;

$method = (new Method('myMethod'))
    ->makeAbstract()
    ->makeFinal()
;

$linter = Build::linter();
$linter->validate($method); // @throws Memio\Validator\Exception\InvalidModelException
```

![UML class diagram](http://yuml.me/b6df7b4a)

## Providing new Constraints

To add new rules to the validator, we first need to create a new `Constraint`:

```php
<?php

namespace Vendor\Project\Validator\Constraint;

use Memio\Validator\Constraint;
use Memio\Validator\Violation;
use Memio\Validator\Violation\NoneViolation;
use Memio\Validator\Violation\SomeViolation;

class ArgumentCannotBeScalar implements Constraint
{
    public function validate($model): Violation
    {
        if (in_array($model->type->name, ['bool', 'float', 'int', 'string'], true)) {
            return new SomeViolation(sprintf('Argument "%s" cannot be scalar', $model->name));
        }

        return new NoneViolation();
    }
}
```

> **Note**: We've named the constraint after its error message.
> This isn't mandatory, but this way it clearly express its purpose.

We then need to register our rule in an `ArgumentValidator`:

```php
// ...

use Memio\Validator\ModelValidator\ArgumentValidator;

$argumentValidator = new ArgumentValidator();
$argumentValidator->add(new ArgumentCannotBeScalar());
```

For each model Memio provides a `ModelValidator`. When providing `Validator` with
an `Argument`, it will call `ArgumentValidator`.

This isn't enough: if we provide a `Method` to `Validator`, we'd like it to also
check its `Arguments`. To do so, we need to assemble `ModelValidators` as follow:

```php
// ...

use Memio\Validator\ModelValidator\CollectionValidator;
use Memio\Validator\ModelValidator\MethodValidator;
use Memio\Validator\ModelValidator\ContractValidator;
use Memio\Validator\ModelValidator\ObjectValidator;
use Memio\Validator\ModelValidator\FileValidator;

$collectionValidator = new CollectionValidator();
$methodValidator = new MethodValidator($argumentValidator, $collectionValidator);
$contractValidator = new ContractValidator($collectionValidator, $methodValidator);
$objectValidator = new ObjectValidator($collectionValidator, $methodValidator);
$fileValidator = new FileValidator($contractValidator, $objectValidator);
```

Finally, we need to create a validator and register our `ModelValidators` in it:

```php
// ...

use Memio\Validator\Validator;

$myValidator = new Validator();
$myValidator->add($argumentValidator);
$myValidator->add($collectionValidator);
$myValidator->add($methodValidator);
$myValidator->add($contractValidator);
$myValidator->add($objectValidator);
$myValidator->add($fileValidator);
```

We'll be able to use it like this:

```php
$myValidator->validate($myModel);
```

## Next readings

* [Examples](04-examples.md)
* [Templates](05-templates.md)
* [Packages](06-packages.md)

Previous pages:

* [PHPdoc Tutorial](02-phpdoc-tutorial.md)
* [Model Tutorial](01-model-tutorial.md)
* [README](../README.md)
