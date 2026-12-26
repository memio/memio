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
use Memio\Model\Constant;
use Memio\Model\File;
use Memio\Model\FullyQualifiedName;
use Memio\Model\Method;
use Memio\Model\Objekt;
use Memio\Model\Phpdoc\LicensePhpdoc;
use Memio\Model\Property;

class FileTest extends PrettyPrinterTestCase
{
    public const FILENAME = 'src/Vendor/Project/MyClass.php';
    public const FULLY_QUALIFIED_NAME = 'Vendor\\Project\\MyClass';

    public const PROJECT_NAME = 'vendor/project';
    public const AUTHOR_NAME = 'Loïc Chardonnet';
    public const AUTHOR_EMAIL = 'loic.chardonnet@gmail.com';

    public function testEmpty(): void
    {
        $file = (new File(self::FILENAME))
            ->setStructure(new Objekt(self::FULLY_QUALIFIED_NAME))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($file);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithLicense(): void
    {
        $file = (new File(self::FILENAME))
            ->setLicensePhpdoc(new LicensePhpdoc(self::PROJECT_NAME, self::AUTHOR_NAME, self::AUTHOR_EMAIL))

            ->setStructure(new Objekt(self::FULLY_QUALIFIED_NAME))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($file);

        $this->assertExpectedCode($generatedCode);
    }

    public function testFull(): void
    {
        $file = (new File(self::FILENAME))
            ->addFullyQualifiedName(new FullyQualifiedName('DateTime'))

            ->setStructure(
                (new Objekt(self::FULLY_QUALIFIED_NAME))
                ->addConstant(new Constant('FIRST_CONSTANT', '0'))
                ->addConstant(new Constant('SECOND_CONSTANT', "'meh'"))

                ->addProperty(new Property('firstProperty'))
                ->addProperty(new Property('secondProperty'))

                ->addMethod(
                    (new Method('firstMethod'))
                    ->addArgument(new Argument('DateTime', 'firstArgument'))
                    ->addArgument(new Argument('array', 'secondArgument'))
                    ->addArgument(new Argument('mixed', 'thirdArgument')),
                )
                ->addMethod(new Method('secondMethod')),
            );

        $generatedCode = $this->prettyPrinter->generateCode($file);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithoutStrictTypes(): void
    {
        $file = (new File(self::FILENAME))
            ->removeStrict()
            ->setStructure(new Objekt(self::FULLY_QUALIFIED_NAME))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($file);

        $this->assertExpectedCode($generatedCode);
    }
}
