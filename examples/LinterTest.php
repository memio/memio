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
use Memio\Model\Method;
use Memio\Model\Objekt;
use Memio\Model\Property;
use Memio\Model\Structure;
use Memio\Validator\Exception\InvalidModelException;
use Memio\Validator\Validator;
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
            (new Method('__construct'))
                ->addArgument((new Argument('DateTime', 'createdAt'))->makePrivate())
                ->addArgument((new Argument('?DateTime', 'updatedAt'))->setDefaultValue('null')),
        ));

        $this->addToAssertionCount(1);
    }

    public function testObjectArgumentWithDefaultValue(): void
    {
        $this->expectException(InvalidModelException::class);

        $this->linter->validate($this->fileWith(
            (new Method('schedule'))
                ->addArgument((new Argument('DateTime', 'createdAt'))->setDefaultValue('42')),
        ));
    }

    public function testPromotedArgumentOutsideOfConstructor(): void
    {
        $this->expectException(InvalidModelException::class);

        $this->linter->validate($this->fileWith(
            (new Method('render'))
                ->addArgument((new Argument('string', 'template'))->makePrivate()),
        ));
    }

    public function testValidPhp81Features(): void
    {
        $this->linter->validate($this->file(
            (new Objekt('Vendor\Project\MyClass'))
                ->addConstant((new Constant('LIMIT', '10'))->makePublic()->makeFinal())
                ->addProperty((new Property('id'))->setType('int')->makeReadonly())
                ->addMethod(
                    (new Method('__construct'))
                        ->addArgument((new Argument('Countable&Iterator', 'items'))->makePrivate()->makeReadonly())
                        ->addArgument((new Argument('Clock', 'clock'))->setDefaultValue('new Clock()'))
                        ->addArgument((new Argument('Status', 'status'))->setDefaultValue('Status::Draft')),
                )
                ->addMethod((new Method('stop'))->setReturnType('never')->setBody('        exit;')),
        ));
        $this->linter->validate($this->file(
            (new Enum('Vendor\Project\Status'))
                ->setBackingType('string')
                ->addCase(new EnumCase('Draft', "'draft'"))
                ->addMethod(new Method('label')),
        ));

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider invalidStructures
     */
    public function testInvalidPhp81Features(Structure $structure): void
    {
        $this->expectException(InvalidModelException::class);

        $this->linter->validate($this->file($structure));
    }

    public static function invalidStructures(): array
    {
        $object = static fn (): Objekt => new Objekt('Vendor\Project\MyClass');
        $enum = static fn (): Enum => new Enum('Vendor\Project\Status');

        return [
            'untyped readonly property' => [$object()->addProperty((new Property('id'))->makeReadonly())],
            'static readonly property' => [$object()->addProperty((new Property('id'))->setType('int')->makeStatic()->makeReadonly())],
            'never property' => [$object()->addProperty((new Property('id'))->setType('never'))],
            'intersection of non objects' => [$object()->addProperty((new Property('id'))->setType('Countable&int'))],
            'untyped readonly argument' => [$object()->addMethod((new Method('__construct'))->addArgument((new Argument('resource', 'stream'))->makeReadonly()))],
            'never argument' => [$object()->addMethod((new Method('stop'))->addArgument(new Argument('never', 'code')))],
            'readonly argument outside of constructor' => [$object()->addMethod((new Method('render'))->addArgument((new Argument('string', 'template'))->makeReadonly()))],
            'final private constant' => [$object()->addConstant((new Constant('LIMIT', '10'))->makePrivate()->makeFinal())],
            'private interface constant' => [(new Contract('Vendor\Project\MyInterface'))->addConstant((new Constant('LIMIT', '10'))->makePrivate())],
            'float enum' => [$enum()->setBackingType('float')],
            'enum case without value' => [$enum()->setBackingType('string')->addCase(new EnumCase('Draft'))],
            'enum case with value' => [$enum()->addCase(new EnumCase('Draft', "'draft'"))],
            'duplicated enum case' => [$enum()->addCase(new EnumCase('Draft'))->addCase(new EnumCase('Draft'))],
            'enum constructor' => [$enum()->addMethod(new Method('__construct'))],
            'abstract enum method' => [$enum()->addMethod((new Method('label'))->makeAbstract())],
        ];
    }

    private function file(Structure $structure): File
    {
        return (new File('src/Vendor/Project/MyClass.php'))->setStructure($structure);
    }

    private function fileWith(Method $method): File
    {
        return (new File('src/Vendor/Project/MyClass.php'))
            ->setStructure((new Objekt('Vendor\Project\MyClass'))->addMethod($method))
        ;
    }
}
