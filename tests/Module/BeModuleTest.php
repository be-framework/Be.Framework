<?php

declare(strict_types=1);

namespace Be\Framework\Tests\Module;

use Be\Framework\BecomingInterface;
use Be\Framework\Exception\UnreachableValidateMethod;
use Be\Framework\Module\BeModule;
use PHPUnit\Framework\TestCase;
use Ray\Di\Injector;

final class BeModuleTest extends TestCase
{
    public function testModuleCanBeInstantiated(): void
    {
        $injector = new Injector(new BeModule());
        $becomming = $injector->getInstance(BecomingInterface::class);
        $this->assertInstanceOf(BecomingInterface::class, $becomming);
    }

    public function testARuleThatNothingCallsIsAnError(): void
    {
        $this->expectException(UnreachableValidateMethod::class);
        $this->expectExceptionMessage('#[Validate] method MyVendor\MyApp\UnreachableRules\DateRange::validateOrder is never called: none of its parameters is $dateRange');

        new Injector(new BeModule('MyVendor\MyApp\UnreachableRules'));
    }

    public function testRulesThatAParameterLeadsToAreAccepted(): void
    {
        $injector = new Injector(new BeModule('MyVendor\MyApp\ReachableRules'));

        $this->assertInstanceOf(BecomingInterface::class, $injector->getInstance(BecomingInterface::class));
    }
}
