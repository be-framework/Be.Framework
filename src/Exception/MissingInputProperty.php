<?php

declare(strict_types=1);

namespace Be\Framework\Exception;

use InvalidArgumentException;
use ReflectionParameter;

use function array_keys;
use function get_object_vars;
use function implode;
use function sprintf;

/**
 * Thrown when an #[Input] parameter has no public property of the same name in the previous object
 *
 * Input flows by name. A name that nothing carries is a mistake in one of the two classes, not a null.
 */
final class MissingInputProperty extends InvalidArgumentException
{
    public static function create(ReflectionParameter $param, object $current): self
    {
        $properties = array_keys(get_object_vars($current));

        return new self(sprintf(
            '#[Input] parameter "%s" in %s::%s has no public property of the same name in %s, which has: %s. ' .
            'Give the parameter the name of the property, or a default value if it may be absent.',
            $param->getName(),
            $param->getDeclaringClass()?->getName() ?? 'Unknown',
            $param->getDeclaringFunction()->getName(),
            $current::class,
            $properties === [] ? '(none)' : implode(', ', $properties),
        ));
    }
}
