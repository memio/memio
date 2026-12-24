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

use Memio\Model\Attribute;
use Memio\Model\Constant;
use Memio\Model\Contract;
use Memio\Model\Enum;
use Memio\Model\EnumCase;
use Memio\Model\File;
use Memio\Model\Method;
use Memio\Model\Phpdoc\Description;
use Memio\Model\Phpdoc\StructurePhpdoc;

class EnumTest extends PrettyPrinterTestCase
{
    public function testEmpty(): void
    {
        $enum = new Enum('Vendor\Project\Status');

        $generatedCode = $this->prettyPrinter->generateCode($enum);

        $this->assertExpectedCode($generatedCode);
    }

    public function testCases(): void
    {
        $enum = (new Enum('Vendor\Project\Status'))
            ->addCase(new EnumCase('Draft'))
            ->addCase(new EnumCase('Published'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($enum);

        $this->assertExpectedCode($generatedCode);
    }

    public function testFull(): void
    {
        $enum = (new Enum('Vendor\Project\Status'))
            ->setPhpdoc((new StructurePhpdoc())->setDescription(new Description('Where an article stands')))
            ->setBackingType('string')
            ->implement(new Contract('Vendor\Project\HasLabel'))
            ->addCase((new EnumCase('Draft', "'draft'"))->addAttribute(new Attribute('Initial')))
            ->addCase(new EnumCase('Published', "'published'"))
            ->addConstant((new Constant('DEFAULT', 'self::Draft'))->makePublic())
            ->addMethod((new Method('label'))->setReturnType('string')->setBody('        return ucfirst($this->value);'))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($enum);

        $this->assertExpectedCode($generatedCode);
    }

    public function testFile(): void
    {
        $enum = (new File('src/Vendor/Project/Priority.php'))->setStructure(
            (new Enum('Vendor\Project\Priority'))
                ->setBackingType('int')
                ->addCase(new EnumCase('Low', '0'))
                ->addCase(new EnumCase('High', '1')),
        );

        $generatedCode = $this->prettyPrinter->generateCode($enum);

        $this->assertExpectedCode($generatedCode);
    }
}
