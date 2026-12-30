<?php

declare(strict_types=1);

namespace Be\Framework\SemanticVariable;

use Be\Framework\Exception\UnreachableValidateMethod;
use Composer\Autoload\ClassLoader;
use ReflectionClass;

use function basename;
use function class_exists;
use function glob;
use function rtrim;
use function str_replace;
use function str_starts_with;
use function strlen;
use function substr;

/**
 * Finds the rules of an ontology that nothing can call
 *
 * Runs once, when the module is configured: at run time only the classes that a parameter names are seen,
 * and a rule that nothing calls is in none of them.
 */
final class ReachableRules
{
    private readonly SemanticValidationMethodResolver $methodResolver;

    public function __construct()
    {
        $this->methodResolver = new SemanticValidationMethodResolver();
    }

    /** @throws UnreachableValidateMethod */
    public function __invoke(string $semanticNamespace): void
    {
        foreach ($this->directories($semanticNamespace) as $directory) {
            foreach ((array) glob($directory . '/*.php') as $file) {
                $class = $semanticNamespace . '\\' . basename((string) $file, '.php');
                if (! class_exists($class)) {
                    continue;
                }

                $this->checkClass(new ReflectionClass($class));
            }
        }
    }

    /** @param ReflectionClass<object> $class */
    private function checkClass(ReflectionClass $class): void
    {
        if ($class->isAbstract()) {
            return;
        }

        foreach ($class->getMethods() as $method) {
            if ($this->methodResolver->isReachable($method, $class->getShortName())) {
                continue;
            }

            throw UnreachableValidateMethod::create($method, $class);
        }
    }

    /** @return list<string> */
    private function directories(string $semanticNamespace): array
    {
        $directories = [];
        foreach (ClassLoader::getRegisteredLoaders() as $loader) {
            foreach ($loader->getPrefixesPsr4() as $prefix => $paths) {
                if (! str_starts_with($semanticNamespace . '\\', $prefix)) {
                    continue;
                }

                $relative = str_replace('\\', '/', substr($semanticNamespace . '\\', strlen($prefix)));
                foreach ($paths as $path) {
                    $directories[] = rtrim($path . '/' . $relative, '/');
                }
            }
        }

        return $directories;
    }
}
