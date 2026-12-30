<?php

declare(strict_types=1);

namespace Be\Framework\Exception;

use LogicException;
use ReflectionClass;
use ReflectionMethod;

use function lcfirst;
use function sprintf;

/**
 * Thrown when a #[Validate] method compares several variables, none of which is the one its class names
 *
 * A semantic class is found by the name of a constructor parameter. DateRange::validate($start, $end)
 * is not found by $start or $end, so nothing would ever call it.
 */
final class UnreachableValidateMethod extends LogicException
{
    /** @param ReflectionClass<object> $class The semantic class, which may inherit the method */
    public static function create(ReflectionMethod $method, ReflectionClass $class): self
    {
        return new self(sprintf(
            '#[Validate] method %s::%s is never called: none of its parameters is $%s, the variable its class names. ' .
            'Move it to the class of one of its parameters.',
            $class->getName(),
            $method->getName(),
            lcfirst($class->getShortName()),
        ));
    }
}
