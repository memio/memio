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

use Memio\Model\Argument;

class ArgumentTest extends PrettyPrinterTestCase
{
    public function testNonTypeHinted(): void
    {
        $argument = new Argument('resource', 'filename');

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('$filename', $generatedCode);
    }

    public function testArray(): void
    {
        $argument = new Argument('array', 'parameters');

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('array $parameters', $generatedCode);
    }

    public function testCallable(): void
    {
        $argument = new Argument('callable', 'factory');

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('callable $factory', $generatedCode);
    }

    public function testObject(): void
    {
        $argument = new Argument('DateTime', 'dateTime');

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('DateTime $dateTime', $generatedCode);
    }

    public function testDefaultNullValueForObject(): void
    {
        $argument = new Argument('DateTime', 'dateTime')
            ->setDefaultValue('null')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('DateTime $dateTime = null', $generatedCode);
    }

    public function testDefaultStringValueForObject(): void
    {
        $argument = new Argument('string', 'status')
            ->setDefaultValue('"A"')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('string $status = "A"', $generatedCode);
    }

    public function testDefaultConstantValueForObject(): void
    {
        $argument = new Argument('string', 'status')
            ->setDefaultValue('self::DEFAULT_STATUS')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('string $status = self::DEFAULT_STATUS', $generatedCode);
    }

    public function testMixed(): void
    {
        $argument = new Argument('mixed', 'value');

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('mixed $value', $generatedCode);
    }

    public function testUnionType(): void
    {
        $argument = new Argument('string|Vendor\Project\Uuid', 'id');

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('string|Uuid $id', $generatedCode);
    }

    public function testVariadic(): void
    {
        $argument = new Argument('string', 'names')
            ->makeVariadic()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('string ...$names', $generatedCode);
    }

    public function testDefaultValueZero(): void
    {
        $argument = new Argument('int', 'offset')
            ->setDefaultValue('0')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($argument);

        $this->assertSame('int $offset = 0', $generatedCode);
    }

    public function testReadonly(): void
    {
        $model = new Argument('int', 'id')->makePrivate()->makeReadonly();

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('private readonly int $id', $generatedCode);
    }

    public function testIntersectionType(): void
    {
        $model = new Argument('Countable&Vendor\Project\Items', 'items');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('Countable&Items $items', $generatedCode);
    }

    public function testDefaultNewObject(): void
    {
        $model = new Argument('Vendor\Project\Clock', 'clock')->setDefaultValue('new Clock()');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('Clock $clock = new Clock()', $generatedCode);
    }

    public function testDefaultEnumCase(): void
    {
        $model = new Argument('Vendor\Project\Status', 'status')->setDefaultValue('Status::Draft');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('Status $status = Status::Draft', $generatedCode);
    }

    public function testUnionOfIntersectionTypes(): void
    {
        $model = new Argument('(Countable&Vendor\Project\MyInterface)|null', 'items');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('(Countable&MyInterface)|null $items', $generatedCode);
    }

    public function testNullType(): void
    {
        $model = new Argument('null', 'nothing');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('null $nothing', $generatedCode);
    }

    public function testSetVisibility(): void
    {
        $model = new Argument('string', 'name')->makePublic()->makePrivateSet();

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('public private(set) string $name', $generatedCode);
    }
}
