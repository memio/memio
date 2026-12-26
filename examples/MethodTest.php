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
use Memio\Model\Attribute;
use Memio\Model\Method;
use Memio\Model\Phpdoc\MethodPhpdoc;
use Memio\Model\Phpdoc\ParameterTag;

class MethodTest extends PrettyPrinterTestCase
{
    public function testWithReturnType(): void
    {
        $body = <<<'EOT'
                    return [];
            EOT;
        $method = (new Method('returnsSomething'))
            ->setReturnType('array')
            ->setBody($body)
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithoutArguments(): void
    {
        $method = new Method('isEnabled');

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithInlineArguments(): void
    {
        $method = new Method('it_has_too_many_argument_yes');
        $method->addArgument(new Argument('int', 'argument1'));
        $method->addArgument(new Argument('int', 'argument2'));

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithMultilineArguments(): void
    {
        $method = new Method('it_has_too_many_argument_yeah');
        $method->addArgument(new Argument('int', 'argument1'));
        $method->addArgument(new Argument('int', 'argument2'));

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithMultilineArgumentsAndReturnType(): void
    {
        $body = <<<'EOT'
                    return [];
            EOT;
        $method = (new Method('it_has_too_many_argument_yeah_yeah'))
            ->addArgument(new Argument('int', 'argument1'))
            ->addArgument(new Argument('int', 'argument2'))
            ->setReturnType('array')
            ->setBody($body)
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithPhpdoc(): void
    {
        $arguments = [
            'Symfony\Component\HttpFoundation\Request' => 'request',
            'int' => 'type',
            'bool' => 'catch',
        ];
        $phpdoc = new MethodPhpdoc();
        $method = (new Method('handle'))
            ->setPhpdoc($phpdoc)
        ;
        foreach ($arguments as $type => $name) {
            $method->addArgument(new Argument($type, $name));
            $phpdoc->addParameterTag(new ParameterTag($type, $name));
        }

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testNoVisibility(): void
    {
        $method = (new Method('it_has_phpspec_style'))
            ->removeVisibility()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testPrivateVisibility(): void
    {
        $method = (new Method('extractMe'))
            ->makePrivate()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testProtectedVisibility(): void
    {
        $method = (new Method('inheritanceIsBad'))
            ->makeProtected()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testStatic(): void
    {
        $method = (new Method('method'))
            ->makeStatic()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithBody(): void
    {
        $body = <<<'EOT'
                    $length = strlen('Nobody expects the spanish inquisition');
            EOT;

        $method = (new Method('method'))
            ->setBody($body)
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testAbstract(): void
    {
        $method = (new Method('method'))->makeAbstract();

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertSame('    abstract public function method();', $generatedCode);
    }

    public function testFinal(): void
    {
        $method = (new Method('isEnabled'))
            ->makeFinal()
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithStaticReturnType(): void
    {
        $method = (new Method('create'))
            ->makeStatic()
            ->setReturnType('static')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithUnionReturnType(): void
    {
        $method = (new Method('find'))
            ->setReturnType('Vendor\Project\User|null')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithAttribute(): void
    {
        $method = (new Method('list'))
            ->addAttribute((new Attribute('Route'))->setArguments("'/users', name: \"users\""))
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testConstructorWithOneArgument(): void
    {
        $method = (new Method('__construct'))
            ->addArgument((new Argument('Vendor\Project\Mailer', 'mailer'))->makePrivate())
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithMultilineVariadicArgument(): void
    {
        $method = (new Method('__construct'))
            ->addArgument(new Argument('string', 'name'))
            ->addArgument((new Argument('string', 'tags'))->makeVariadic())
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithPromotedArguments(): void
    {
        $method = (new Method('__construct'))
            ->addArgument((new Argument('Vendor\Project\Mailer', 'mailer'))->makePrivate())
            ->addArgument((new Argument('?bool', 'debug'))->makeProtected())
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithNeverReturnType(): void
    {
        $method = (new Method('stop'))
            ->setReturnType('never')
            ->setBody('        exit;')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }

    public function testWithOverrideAttribute(): void
    {
        $method = (new Method('getName'))
            ->addAttribute(new Attribute('Override'))
            ->setReturnType('(Countable&Vendor\Project\MyInterface)|null')
        ;

        $generatedCode = $this->prettyPrinter->generateCode($method);

        $this->assertExpectedCode($generatedCode);
    }
}
