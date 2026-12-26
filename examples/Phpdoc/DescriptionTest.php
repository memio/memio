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

namespace Memio\Memio\Examples\Phpdoc;

use Memio\Memio\Examples\PrettyPrinterTestCase;
use Memio\Model\Phpdoc\Description;

class DescriptionTest extends PrettyPrinterTestCase
{
    public function testShortDescription(): void
    {
        $description = new Description('Short descriptions are put on one line');

        $generatedCode = $this->prettyPrinter->generateCode($description);

        $this->assertSame('Short descriptions are put on one line', $generatedCode);
    }

    public function testLongDescription(): void
    {
        $description = (new Description('Long descriptions are put on many lines'))
            ->addEmptyLine()
            ->addLine('It can also have empty lines')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($description);

        $this->assertExpectedCode($generatedCode);
    }

    public function testQuotes(): void
    {
        $description = new Description('It\'s a "quoted" <description>');

        $generatedCode = $this->prettyPrinter->generateCode($description);

        $this->assertSame('It\'s a "quoted" <description>', $generatedCode);
    }
}
