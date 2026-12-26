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

class ConstantTest extends PrettyPrinterTestCase
{
    public function testIntegerValue(): void
    {
        $constant = new Constant('INTEGER_VALUE', '0');

        $generatedCode = $this->prettyPrinter->generateCode($constant);

        $this->assertSame('    const INTEGER_VALUE = 0;', $generatedCode);
    }

    public function testStringValue(): void
    {
        $constant = new Constant('STRING_VALUE', "'meh'");

        $generatedCode = $this->prettyPrinter->generateCode($constant);

        $this->assertSame("    const STRING_VALUE = 'meh';", $generatedCode);
    }

    public function testBooleanValue(): void
    {
        $constant = new Constant('BOOLEAN_VALUE', 'true');

        $generatedCode = $this->prettyPrinter->generateCode($constant);

        $this->assertSame('    const BOOLEAN_VALUE = true;', $generatedCode);
    }

    public function testArrayValue(): void
    {
        $constant = new Constant('ARRAY_VALUE', "['a', 'b']");

        $generatedCode = $this->prettyPrinter->generateCode($constant);

        $this->assertSame("    const ARRAY_VALUE = ['a', 'b'];", $generatedCode);
    }

    public function testExpressionValue(): void
    {
        $constant = new Constant('EXPRESSION_VALUE', "'Nobody expects the '.self::SPANISH_INQUISITION + 1");

        $generatedCode = $this->prettyPrinter->generateCode($constant);

        $this->assertSame("    const EXPRESSION_VALUE = 'Nobody expects the '.self::SPANISH_INQUISITION + 1;", $generatedCode);
    }

    public function testVisibility(): void
    {
        $model = (new Constant('LIMIT', '10'))->makePrivate();

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    private const LIMIT = 10;', $generatedCode);
    }

    public function testFinal(): void
    {
        $model = (new Constant('LIMIT', '10'))->makeFinal()->makePublic();

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    final public const LIMIT = 10;', $generatedCode);
    }

    public function testType(): void
    {
        $model = (new Constant('LIMIT', '10'))->makePublic()->setType('int');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    public const int LIMIT = 10;', $generatedCode);
    }

    public function testNullableType(): void
    {
        $model = (new Constant('DEFAULT_CLOCK', 'null'))->setType('?Vendor\Project\Clock');

        $generatedCode = $this->prettyPrinter->generateCode($model);

        $this->assertSame('    const ?Clock DEFAULT_CLOCK = null;', $generatedCode);
    }
}
