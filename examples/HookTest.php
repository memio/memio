<?php

declare(strict_types=1);

/*
 * This file is part of the memio/memio package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Memio\Memio\Examples;

use Memio\Model\Constant;
use Memio\Model\Contract;
use Memio\Model\Hook;
use Memio\Model\Method;
use Memio\Model\Objekt;
use Memio\Model\Property;

class HookTest extends PrettyPrinterTestCase
{
    public function testProperty(): void
    {
        $property = new Property('name')
            ->makePublic()
            ->setType('string')
            ->setDefaultValue("'jane'")
            ->addHook(new Hook('get')->setBody('            return ucfirst($this->name);'))
            ->addHook(new Hook('set')->setBody('            $this->name = trim($value);'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertExpectedCode($generatedCode);
    }

    public function testEmptyHook(): void
    {
        $property = new Property('name')->addHook(new Hook('set'));

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertExpectedCode($generatedCode);
    }

    public function testInObject(): void
    {
        $name = new Property('name')
            ->makePublic()
            ->setType('string')
            ->addHook(new Hook('get')->setBody('            return ucfirst($this->name);'))
            ->addHook(new Hook('set')->setBody('            $this->name = trim($value);'))
        ;
        $objekt = new Objekt('Vendor\Project\User')
            ->addProperty(new Property('id')->setType('int'))
            ->addProperty($name)
            ->addMethod(new Method('rename'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($objekt);

        $this->assertExpectedCode($generatedCode);
    }

    public function testInContract(): void
    {
        $contract = new Contract('Vendor\Project\HasName')
            ->addConstant(new Constant('MAX_LENGTH', '42'))
            ->addProperty(new Property('fullName')->makePublic()->setType('string')->addHook(new Hook('get')))
            ->addProperty(new Property('name')->makePublic()->setType('string')->addHook(new Hook('get'))->addHook(new Hook('set')))
            ->addMethod(new Method('rename'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($contract);

        $this->assertExpectedCode($generatedCode);
    }
}
