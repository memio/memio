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
use Memio\Model\Phpdoc\PropertyPhpdoc;
use Memio\Model\Phpdoc\VariableTag;
use Memio\Model\Property;

class PropertyTest extends PrettyPrinterTestCase
{
    public function testSimpleOne(): void
    {
        $property = new Property('dateTime');

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    private $dateTime;', $generatedCode);
    }

    public function testWithPhpdoc(): void
    {
        $property = new Property('myClass')
            ->setPhpdoc(
                new PropertyPhpdoc()
                ->setVariableTag(new VariableTag('Memio\Memio\MyClass')),
            )
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertExpectedCode($generatedCode);
    }

    public function testPublicVisibility(): void
    {
        $property = new Property('dto')
            ->makePublic()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    public $dto;', $generatedCode);
    }

    public function testProtectedVisibility(): void
    {
        $property = new Property('inheritanceIsBad')
            ->makeProtected()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    protected $inheritanceIsBad;', $generatedCode);
    }

    public function testStatic(): void
    {
        $property = new Property('property')
            ->makeStatic()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    private static $property;', $generatedCode);
    }

    public function testDefaultValue(): void
    {
        $property = new Property('property')
            ->setDefaultValue("'default'")
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    private $property = \'default\';', $generatedCode);
    }

    public function testType(): void
    {
        $property = new Property('createdAt')
            ->setType('DateTimeInterface')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    private DateTimeInterface $createdAt;', $generatedCode);
    }

    public function testNullableType(): void
    {
        $property = new Property('createdAt')
            ->setType('?Vendor\Project\MyClass')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    private ?MyClass $createdAt;', $generatedCode);
    }

    public function testUnionType(): void
    {
        $property = new Property('identifier')
            ->setType('int|string|null')
            ->setDefaultValue('null')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    private int|string|null $identifier = null;', $generatedCode);
    }

    public function testStaticType(): void
    {
        $property = new Property('count')
            ->makeStatic()
            ->setType('int')
            ->setDefaultValue('0')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertSame('    private static int $count = 0;', $generatedCode);
    }

    public function testAttribute(): void
    {
        $property = new Property('name')
            ->addAttribute(new Attribute('Column')->setArguments("name: 'full_name', length: 255"))
            ->setType('string')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($property);

        $this->assertExpectedCode($generatedCode);
    }

    public function testReadonly(): void
    {
        $model = new Property('id')->makeReadonly()->setType('int');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    private readonly int $id;', $generatedCode);
    }

    public function testIntersectionType(): void
    {
        $model = new Property('items')->setType('Countable&Vendor\Project\Items');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    private Countable&Items $items;', $generatedCode);
    }

    public function testUnionOfIntersectionTypes(): void
    {
        $model = new Property('items')->setType('(Countable&Vendor\Project\MyInterface)|null')->setDefaultValue('null');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    private (Countable&MyInterface)|null $items = null;', $generatedCode);
    }

    public function testTrueType(): void
    {
        $model = new Property('isEnabled')->setType('true');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    private true $isEnabled;', $generatedCode);
    }

    public function testSetVisibility(): void
    {
        $model = new Property('name')->makePublic()->makePrivateSet()->setType('string');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    public private(set) string $name;', $generatedCode);
    }

    public function testFinal(): void
    {
        $model = new Property('name')->makePublic()->makeFinal()->setType('string');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    final public string $name;', $generatedCode);
    }

    public function testAllModifiers(): void
    {
        $model = new Property('name')->makeFinal()->makePublic()->makeProtectedSet()->makeReadonly()->setType('string');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    final public protected(set) readonly string $name;', $generatedCode);
    }
}
