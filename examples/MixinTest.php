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

use Memio\Model\Constant;
use Memio\Model\Enum;
use Memio\Model\EnumCase;
use Memio\Model\File;
use Memio\Model\Method;
use Memio\Model\Mixin;
use Memio\Model\Objekt;
use Memio\Model\Phpdoc\Description;
use Memio\Model\Phpdoc\StructurePhpdoc;
use Memio\Model\Property;

class MixinTest extends PrettyPrinterTestCase
{
    public function testEmpty(): void
    {
        $mixin = new Mixin('Vendor\Project\HasName');

        $generatedCode = $this->prettyPrinter->generateCode($mixin);

        $this->assertExpectedCode($generatedCode);
    }

    public function testFull(): void
    {
        $mixin = (new Mixin('Vendor\Project\HasTimestamps'))
            ->setPhpdoc((new StructurePhpdoc())->setDescription(new Description('Knows when it was created')))
            ->addMixin(new Mixin('Vendor\Project\HasClock'))
            ->addMixin(new Mixin('Vendor\Project\HasTimezone'))
            ->addConstant((new Constant('FORMAT', "'c'"))->makePrivate())
            ->addProperty((new Property('createdAt'))->setType('DateTimeImmutable'))
            ->addMethod((new Method('getCreatedAt'))->setReturnType('DateTimeImmutable')->setBody('        return $this->createdAt;'))
            ->addMethod((new Method('getId'))->makePrivate()->makeAbstract()->setReturnType('int'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($mixin);

        $this->assertExpectedCode($generatedCode);
    }

    public function testInObject(): void
    {
        $objekt = (new Objekt('Vendor\Project\User'))
            ->addMixin(new Mixin('Vendor\Project\HasName'))
            ->addMixin(new Mixin('Vendor\Project\HasEmail'))
            ->addProperty((new Property('id'))->setType('int'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($objekt);

        $this->assertExpectedCode($generatedCode);
    }

    public function testAloneInObject(): void
    {
        $objekt = (new Objekt('Vendor\Project\User'))
            ->addMixin(new Mixin('Vendor\Project\HasName'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($objekt);

        $this->assertExpectedCode($generatedCode);
    }

    public function testInEnum(): void
    {
        $enum = (new Enum('Vendor\Project\Status'))
            ->addMixin(new Mixin('Vendor\Project\HasLabel'))
            ->addCase(new EnumCase('Draft'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($enum);

        $this->assertExpectedCode($generatedCode);
    }

    public function testFile(): void
    {
        $file = (new File('src/Vendor/Project/HasName.php'))->setStructure(
            (new Mixin('Vendor\Project\HasName'))
                ->addProperty((new Property('name'))->setType('string')),
        );

        $generatedCode = $this->prettyPrinter->generateCode($file);

        $this->assertExpectedCode($generatedCode);
    }
}
