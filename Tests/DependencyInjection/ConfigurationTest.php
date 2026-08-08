<?php

declare(strict_types=1);

namespace Linderp\SuluSwissQRBillBundle\Tests\DependencyInjection;

use Linderp\SuluSwissQRBillBundle\DependencyInjection\Configuration;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Processor;

final class ConfigurationTest extends TestCase
{
    public function testItNormalizesBillingConfigurationAndAppliesDefaults(): void
    {
        $configuration = (new Processor())->processConfiguration(new Configuration(), [[
            'iban' => 'CH5604835012345678009',
            'name' => 'Refashion',
            'street' => 'Main Street',
            'postalCode' => 8000,
            'city' => 'Zürich',
        ]]);

        self::assertSame([
            'iban' => 'CH5604835012345678009',
            'name' => 'Refashion',
            'street' => 'Main Street',
            'postalCode' => 8000,
            'city' => 'Zürich',
            'buildingNumber' => null,
            'country' => 'CH',
        ], $configuration);
    }

    public function testItRetainsAnExplicitBuildingNumberAndCountry(): void
    {
        $configuration = (new Processor())->processConfiguration(new Configuration(), [[
            'iban' => 'CH5604835012345678009',
            'name' => 'Refashion',
            'street' => 'Main Street',
            'buildingNumber' => '12a',
            'postalCode' => 8000,
            'city' => 'Zürich',
            'country' => 'LI',
        ]]);

        self::assertSame('12a', $configuration['buildingNumber']);
        self::assertSame('LI', $configuration['country']);
    }
}
