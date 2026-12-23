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
use Memio\Model\File;
use Memio\Model\Method;
use Memio\Model\Objekt;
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

    private function fileWith(Method $method): File
    {
        return (new File('src/Vendor/Project/MyClass.php'))
            ->setStructure((new Objekt('Vendor\Project\MyClass'))->addMethod($method))
        ;
    }
}
