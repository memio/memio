<?php

declare(strict_types=1);

/*
 * This file is part of the Memio project.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Memio\Memio\Examples;

use Memio\Memio\Config\Build;
use Memio\Model\Argument;
use Memio\Model\Constant;
use Memio\Model\Contract;
use Memio\Model\Enum;
use Memio\Model\EnumCase;
use Memio\Model\File;
use Memio\Model\Hook;
use Memio\Model\Method;
use Memio\Model\Mixin;
use Memio\Model\Objekt;
use Memio\Model\Property;
use Memio\Model\Structure;
use Memio\Validator\Exception\InvalidModelException;
use Memio\Validator\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class LinterTest extends TestCase
{
    private Validator $linter;

    protected function setUp(): void
    {
        $this->linter = Build::linter();
    }

    public function testValidClass(): void
    {
        $this->linter->validate($this->fileWith(
            new Method('__construct')
                ->addArgument(new Argument('DateTime', 'createdAt')->makePrivate())
                ->addArgument(new Argument('?DateTime', 'updatedAt')->setDefaultValue('null')),
        ));

        $this->addToAssertionCount(1);
    }

    public function testObjectArgumentWithDefaultValue(): void
    {
        $this->expectException(InvalidModelException::class);

        $this->linter->validate($this->fileWith(
            new Method('schedule')
                ->addArgument(new Argument('DateTime', 'createdAt')->setDefaultValue('42')),
        ));
    }

    public function testPromotedArgumentOutsideOfConstructor(): void
    {
        $this->expectException(InvalidModelException::class);

        $this->linter->validate($this->fileWith(
            new Method('render')
                ->addArgument(new Argument('string', 'template')->makePrivate()),
        ));
    }

    public function testValidPhp81Features(): void
    {
        $this->linter->validate($this->file(
            new Objekt('Vendor\Project\MyClass')
                ->addConstant(new Constant('LIMIT', '10')->makePublic()->makeFinal())
                ->addProperty(new Property('id')->setType('int')->makeReadonly())
                ->addMethod(
                    new Method('__construct')
                        ->addArgument(new Argument('Countable&Iterator', 'items')->makePrivate()->makeReadonly())
                        ->addArgument(new Argument('Clock', 'clock')->setDefaultValue('new Clock()'))
                        ->addArgument(new Argument('Status', 'status')->setDefaultValue('Status::Draft')),
                )
                ->addMethod(new Method('stop')->setReturnType('never')->setBody('        exit;')),
        ));
        $this->linter->validate($this->file(
            new Enum('Vendor\Project\Status')
                ->setBackingType('string')
                ->addCase(new EnumCase('Draft', "'draft'"))
                ->addMethod(new Method('label')),
        ));

        $this->addToAssertionCount(1);
    }

    public function testValidMixins(): void
    {
        $hasName = new Mixin('Vendor\Project\HasName')
            ->addProperty(new Property('name')->setType('string')->makeReadonly())
            ->addMethod(new Method('getId')->makePrivate()->makeAbstract())
            ->addMethod(new Method('create')->makeStatic()->makeAbstract())
        ;
        $this->linter->validate($this->file($hasName));
        $this->linter->validate($this->file(
            new Objekt('Vendor\Project\MyClass')
                ->makeReadonly()
                ->addMixin($hasName)
                ->addMixin(new Mixin('Vendor\Project\HasEmail')),
        ));
        $this->linter->validate($this->file(
            new Enum('Vendor\Project\Status')
                ->addMixin(new Mixin('Vendor\Project\HasLabel')->addMethod(new Method('label'))),
        ));

        $this->addToAssertionCount(1);
    }

    public function testValidHooks(): void
    {
        $this->linter->validate($this->file(
            new Objekt('Vendor\Project\MyClass')
                ->addProperty(
                    new Property('name')
                        ->makePublic()
                        ->makePrivateSet()
                        ->setType('string')
                        ->setDefaultValue("''")
                        ->addHook(new Hook('get')->setBody('            return ucfirst($this->name);')),
                ),
        ));
        $this->linter->validate($this->file(
            new Contract('Vendor\Project\HasName')
                ->addProperty(new Property('name')->makePublic()->setType('string')->addHook(new Hook('get'))),
        ));

        $this->addToAssertionCount(1);
    }

    public function testValidPhp82And83Features(): void
    {
        $this->linter->validate($this->file(
            new Objekt('Vendor\Project\MyClass')
                ->makeFinal()
                ->makeReadonly()
                ->extend(new Objekt('Vendor\Project\MyParent')->makeReadonly())
                ->addConstant(new Constant('LIMIT', '10')->setType('int'))
                ->addProperty(new Property('items')->setType('(Countable&Iterator)|null'))
                ->addMethod(
                    new Method('__construct')
                        ->addArgument(new Argument('null|true', 'isEnabled')->makePrivate())
                        ->addArgument(new Argument('callable', 'factory')),
                ),
        ));

        $this->addToAssertionCount(1);
    }

    #[DataProvider('invalidStructures')]
    public function testInvalidStructures(Structure $structure): void
    {
        $this->expectException(InvalidModelException::class);

        $this->linter->validate($this->file($structure));
    }

    public static function invalidStructures(): array
    {
        $object = static fn (): Objekt => new Objekt('Vendor\Project\MyClass');
        $enum = static fn (): Enum => new Enum('Vendor\Project\Status');
        $mixin = static fn (): Mixin => new Mixin('Vendor\Project\HasName');

        return [
            'untyped readonly property' => [$object()->addProperty(new Property('id')->makeReadonly())],
            'static readonly property' => [$object()->addProperty(new Property('id')->setType('int')->makeStatic()->makeReadonly())],
            'never property' => [$object()->addProperty(new Property('id')->setType('never'))],
            'intersection of non objects' => [$object()->addProperty(new Property('id')->setType('Countable&int'))],
            'untyped readonly argument' => [$object()->addMethod(new Method('__construct')->addArgument(new Argument('resource', 'stream')->makeReadonly()))],
            'never argument' => [$object()->addMethod(new Method('stop')->addArgument(new Argument('never', 'code')))],
            'readonly argument outside of constructor' => [$object()->addMethod(new Method('render')->addArgument(new Argument('string', 'template')->makeReadonly()))],
            'final private constant' => [$object()->addConstant(new Constant('LIMIT', '10')->makePrivate()->makeFinal())],
            'private interface constant' => [new Contract('Vendor\Project\MyInterface')->addConstant(new Constant('LIMIT', '10')->makePrivate())],
            'callable constant' => [$object()->addConstant(new Constant('FACTORY', "'time'")->setType('callable'))],
            'void constant' => [$object()->addConstant(new Constant('LIMIT', '10')->setType('void'))],
            'redundant constant type' => [$object()->addConstant(new Constant('LIMIT', '10')->setType('int|int'))],
            'callable property' => [$object()->addProperty(new Property('factory')->setType('callable'))],
            'redundant property type' => [$object()->addProperty(new Property('isEnabled')->setType('bool|true'))],
            'redundant argument type' => [$object()->addMethod(new Method('enable')->addArgument(new Argument('?null', 'isEnabled')))],
            'untyped property in readonly class' => [$object()->makeReadonly()->addProperty(new Property('id'))],
            'readonly property with a default value' => [$object()->addProperty(new Property('limit')->setType('int')->makeReadonly()->setDefaultValue('10'))],
            'property with a default value in readonly class' => [$object()->makeReadonly()->addProperty(new Property('limit')->setType('int')->setDefaultValue('10'))],
            'final private property' => [$object()->addProperty(new Property('name')->makeFinal())],
            'untyped property with set visibility' => [$object()->addProperty(new Property('name')->makePublic()->makePrivateSet())],
            'static property with set visibility' => [$object()->addProperty(new Property('total')->makePublic()->setType('int')->makeStatic()->makePrivateSet())],
            'set visibility wider than visibility' => [$object()->addProperty(new Property('name')->setType('string')->makePublicSet())],
            'argument with set visibility outside of constructor' => [$object()->addMethod(new Method('rename')->addArgument(new Argument('string', 'name')->makePrivateSet()))],
            'static property with hook' => [$object()->addProperty(new Property('name')->makeStatic()->addHook(new Hook('get')))],
            'readonly property with hook' => [$object()->addProperty(new Property('name')->setType('string')->makeReadonly()->addHook(new Hook('get')))],
            'property with hook in readonly class' => [$object()->makeReadonly()->addProperty(new Property('name')->setType('string')->addHook(new Hook('get')))],
            'unknown hook' => [$object()->addProperty(new Property('name')->addHook(new Hook('unset')))],
            'default value for a virtual property' => [$object()->addProperty(new Property('name')->setDefaultValue("''")->addHook(new Hook('get')))],
            'set visibility for a virtual property that can only be read' => [$object()->addProperty(new Property('name')->setType('string')->makePrivateSet()->addHook(new Hook('get')))],
            'interface property without hook' => [new Contract('Vendor\Project\HasName')->addProperty(new Property('name')->makePublic())],
            'private interface property' => [new Contract('Vendor\Project\HasName')->addProperty(new Property('name')->addHook(new Hook('get')))],
            'final interface property' => [new Contract('Vendor\Project\HasName')->addProperty(new Property('name')->makePublic()->makeFinal()->addHook(new Hook('get')))],
            'interface property hook with body' => [new Contract('Vendor\Project\HasName')->addProperty(new Property('name')->makePublic()->addHook(new Hook('get')->setBody('            return $this->name;')))],
            'static property in readonly class' => [$object()->makeReadonly()->addProperty(new Property('id')->setType('int')->makeStatic())],
            'readonly class with a parent that is not readonly' => [$object()->makeReadonly()->extend(new Objekt('Vendor\Project\MyParent'))],
            'float enum' => [$enum()->setBackingType('float')],
            'enum case without value' => [$enum()->setBackingType('string')->addCase(new EnumCase('Draft'))],
            'enum case with value' => [$enum()->addCase(new EnumCase('Draft', "'draft'"))],
            'duplicated enum case' => [$enum()->addCase(new EnumCase('Draft'))->addCase(new EnumCase('Draft'))],
            'enum constructor' => [$enum()->addMethod(new Method('__construct'))],
            'abstract enum method' => [$enum()->addMethod(new Method('label')->makeAbstract())],
            'enum with a mixin that has a property' => [$enum()->addMixin($mixin()->addProperty(new Property('name')))],
            'enum with the same mixin twice' => [$enum()->addMixin($mixin())->addMixin($mixin())],
            'class with the same mixin twice' => [$object()->addMixin($mixin())->addMixin($mixin())],
            'readonly class with a mixin that has a property that is not readonly' => [$object()->makeReadonly()->addMixin($mixin()->addProperty(new Property('name')->setType('string')))],
            'mixin with the same mixin twice' => [$mixin()->addMixin(new Mixin('Vendor\Project\HasEmail'))->addMixin(new Mixin('Vendor\Project\HasEmail'))],
            'mixin that uses itself' => [$mixin()->addMixin($mixin())],
            'duplicated mixin property' => [$mixin()->addProperty(new Property('name'))->addProperty(new Property('name'))],
            'mixin with a final private constant' => [$mixin()->addConstant(new Constant('LIMIT', '10')->makePrivate()->makeFinal())],
            'mixin with an abstract method that has a body' => [$mixin()->addMethod(new Method('getName')->makeAbstract()->setBody('        return $this->name;'))],
        ];
    }

    private function file(Structure $structure): File
    {
        return new File('src/Vendor/Project/MyClass.php')->setStructure($structure);
    }

    private function fileWith(Method $method): File
    {
        return new File('src/Vendor/Project/MyClass.php')
            ->setStructure(new Objekt('Vendor\Project\MyClass')->addMethod($method))
        ;
    }
}
