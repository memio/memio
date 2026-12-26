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
        $argumentValidator->add(new \Memio\Linter\IntersectionTypeCanOnlyHaveObjects());
        $argumentValidator->add(new \Memio\Linter\ObjectArgumentCanOnlyDefaultToNull());
        $argumentValidator->add(new \Memio\Linter\OnlyArgumentsCanBeCallable());
        $argumentValidator->add(new \Memio\Linter\ReadonlyArgumentMustHaveType());
        $argumentValidator->add(new \Memio\Linter\ReturnOnlyTypesCanOnlyBeUsedByMethods());
        $argumentValidator->add(new \Memio\Linter\TypeCannotBeRedundant());

        $collectionValidator = new \Memio\Validator\ModelValidator\CollectionValidator();
        $collectionValidator->add(new \Memio\Linter\CollectionCannotHaveNameDuplicates());

        $constantValidator = new \Memio\Validator\ModelValidator\ConstantValidator();
        $constantValidator->add(new \Memio\Linter\ConstantCannotBeBothFinalAndPrivate());
        $constantValidator->add(new \Memio\Linter\IntersectionTypeCanOnlyHaveObjects());
        $constantValidator->add(new \Memio\Linter\OnlyArgumentsCanBeCallable());
        $constantValidator->add(new \Memio\Linter\ReturnOnlyTypesCanOnlyBeUsedByMethods());
        $constantValidator->add(new \Memio\Linter\TypeCannotBeRedundant());

        $propertyValidator = new \Memio\Validator\ModelValidator\PropertyValidator();
        $propertyValidator->add(new \Memio\Linter\IntersectionTypeCanOnlyHaveObjects());
        $propertyValidator->add(new \Memio\Linter\OnlyArgumentsCanBeCallable());
        $propertyValidator->add(new \Memio\Linter\ReadonlyPropertyCannotBeStatic());
        $propertyValidator->add(new \Memio\Linter\ReadonlyPropertyMustHaveType());
        $propertyValidator->add(new \Memio\Linter\ReturnOnlyTypesCanOnlyBeUsedByMethods());
        $propertyValidator->add(new \Memio\Linter\TypeCannotBeRedundant());

        $methodValidator = new \Memio\Validator\ModelValidator\MethodValidator($argumentValidator, $collectionValidator);
        $methodValidator->add(new \Memio\Linter\AbstractMethodCannotHaveBody());
        $methodValidator->add(new \Memio\Linter\MethodCannotBeBothAbstractAndFinal());
        $methodValidator->add(new \Memio\Linter\MethodCannotBeBothAbstractAndPrivate());
        $methodValidator->add(new \Memio\Linter\MethodCannotBeBothAbstractAndStatic());
        $methodValidator->add(new \Memio\Linter\OnlyConstructorCanHavePromotedArguments());

        $contractValidator = new \Memio\Validator\ModelValidator\ContractValidator($collectionValidator, $methodValidator, $constantValidator);
        $contractValidator->add(new \Memio\Linter\InterfaceConstantsCanOnlyBePublic());
        $contractValidator->add(new \Memio\Linter\InterfaceMethodsCanOnlyBePublic());
        $contractValidator->add(new \Memio\Linter\InterfaceMethodsCannotBeFinal());
        $contractValidator->add(new \Memio\Linter\InterfaceMethodsCannotBeStatic());
        $contractValidator->add(new \Memio\Linter\InterfaceMethodsCannotHaveBody());

        $objectValidator = new \Memio\Validator\ModelValidator\ObjectValidator($collectionValidator, $methodValidator, $constantValidator, $propertyValidator);
        $objectValidator->add(new \Memio\Linter\ConcreteClassMethodsCannotBeAbstract());
        $objectValidator->add(new \Memio\Linter\ReadonlyObjectCanOnlyExtendReadonlyObject());
        $objectValidator->add(new \Memio\Linter\ReadonlyObjectPropertiesCannotBeStatic());
        $objectValidator->add(new \Memio\Linter\ReadonlyObjectPropertiesMustHaveType());

        $enumValidator = new \Memio\Validator\ModelValidator\EnumValidator($collectionValidator, $methodValidator, $constantValidator);
        $enumValidator->add(new \Memio\Linter\EnumBackingTypeCanOnlyBeIntOrString());
        $enumValidator->add(new \Memio\Linter\EnumCannotHaveReservedMethods());
        $enumValidator->add(new \Memio\Linter\EnumCaseValuesMustMatchBackingType());
        $enumValidator->add(new \Memio\Linter\EnumMethodsCannotBeAbstract());

        $fileValidator = new \Memio\Validator\ModelValidator\FileValidator($contractValidator, $objectValidator, $enumValidator);

        $linter = new Validator();
        $linter->add($argumentValidator);
        $linter->add($collectionValidator);
        $linter->add($constantValidator);
        $linter->add($propertyValidator);
        $linter->add($methodValidator);
        $linter->add($contractValidator);
        $linter->add($objectValidator);
        $linter->add($enumValidator);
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
        $line->add(new \Memio\TwigTemplateEngine\TwigExtension\Line\EnumLineStrategy());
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
