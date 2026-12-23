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

namespace Memio\Memio\Config;

use Memio\PrettyPrinter\PrettyPrinter;
use Memio\Validator\Validator;

class Build
{
    /**
     * @return Validator
     */
    public static function linter()
    {
        $argumentValidator = new \Memio\Validator\ModelValidator\ArgumentValidator();
        $argumentValidator->add(new \Memio\Linter\ObjectArgumentCanOnlyDefaultToNull());

        $collectionValidator = new \Memio\Validator\ModelValidator\CollectionValidator();
        $collectionValidator->add(new \Memio\Linter\CollectionCannotHaveNameDuplicates());

        $methodValidator = new \Memio\Validator\ModelValidator\MethodValidator($argumentValidator, $collectionValidator);
        $methodValidator->add(new \Memio\Linter\AbstractMethodCannotHaveBody());
        $methodValidator->add(new \Memio\Linter\MethodCannotBeBothAbstractAndFinal());
        $methodValidator->add(new \Memio\Linter\MethodCannotBeBothAbstractAndPrivate());
        $methodValidator->add(new \Memio\Linter\MethodCannotBeBothAbstractAndStatic());
        $methodValidator->add(new \Memio\Linter\OnlyConstructorCanHavePromotedArguments());

        $contractValidator = new \Memio\Validator\ModelValidator\ContractValidator($collectionValidator, $methodValidator);
        $contractValidator->add(new \Memio\Linter\InterfaceMethodsCanOnlyBePublic());
        $contractValidator->add(new \Memio\Linter\InterfaceMethodsCannotBeFinal());
        $contractValidator->add(new \Memio\Linter\InterfaceMethodsCannotBeStatic());
        $contractValidator->add(new \Memio\Linter\InterfaceMethodsCannotHaveBody());

        $objectValidator = new \Memio\Validator\ModelValidator\ObjectValidator($collectionValidator, $methodValidator);
        $objectValidator->add(new \Memio\Linter\ConcreteClassMethodsCannotBeAbstract());

        $fileValidator = new \Memio\Validator\ModelValidator\FileValidator($contractValidator, $objectValidator);

        $linter = new Validator();
        $linter->add($argumentValidator);
        $linter->add($collectionValidator);
        $linter->add($methodValidator);
        $linter->add($contractValidator);
        $linter->add($objectValidator);
        $linter->add($fileValidator);

        return $linter;
    }

    /**
     * @return PrettyPrinter
     */
    public static function prettyPrinter()
    {
        $loader = new \Twig\Loader\FilesystemLoader(\Memio\TwigTemplateEngine\Config\Locate::templates());
        // Twig escapes HTML by default, but the templates generate PHP code
        $twig = new \Twig\Environment($loader, ['autoescape' => false]);

        $line = new \Memio\TwigTemplateEngine\TwigExtension\Line\Line();
        $line->add(new \Memio\TwigTemplateEngine\TwigExtension\Line\ContractLineStrategy());
        $line->add(new \Memio\TwigTemplateEngine\TwigExtension\Line\FileLineStrategy());
        $line->add(new \Memio\TwigTemplateEngine\TwigExtension\Line\MethodPhpdocLineStrategy());
        $line->add(new \Memio\TwigTemplateEngine\TwigExtension\Line\ObjectLineStrategy());
        $line->add(new \Memio\TwigTemplateEngine\TwigExtension\Line\StructurePhpdocLineStrategy());

        $twig->addExtension(new \Memio\TwigTemplateEngine\TwigExtension\Type());
        $twig->addExtension(new \Memio\TwigTemplateEngine\TwigExtension\Whitespace($line));

        $templateEngine = new \Memio\TwigTemplateEngine\TwigTemplateEngine($twig);
        $prettyPrinter = new PrettyPrinter($templateEngine);

        return $prettyPrinter;
    }
}
