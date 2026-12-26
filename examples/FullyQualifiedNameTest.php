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

use Memio\Model\FullyQualifiedName;

class FullyQualifiedNameTest extends PrettyPrinterTestCase
{
    public function testSimpleOne(): void
    {
        $fullyQualifiedName = new FullyQualifiedName('\\DateTime');

        $generatedCode = $this->prettyPrinter->generateCode($fullyQualifiedName);

        $this->assertSame('use DateTime;', $generatedCode);
    }

    public function testWithAlias(): void
    {
        $fullyQualifiedName = (new FullyQualifiedName('\\ArrayObject'))
            ->setAlias('StdArray')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($fullyQualifiedName);

        $this->assertSame('use ArrayObject as StdArray;', $generatedCode);
    }
}
