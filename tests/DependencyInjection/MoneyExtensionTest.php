<?php

namespace Garak\Money\Tests\DependencyInjection;

use Garak\Money\DependencyInjection\MoneyExtension;
use Garak\Money\DoctrineType\MoneyType;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class MoneyExtensionTest extends TestCase
{
    #[DoesNotPerformAssertions]
    public function testLoad(): void
    {
        $container = self::createStub(ContainerBuilder::class);
        $ext = new MoneyExtension();
        $ext->load([], $container);
    }

    public function testDoctrineTypeIsTaggedWithConfiguredCurrency(): void
    {
        $container = new ContainerBuilder();
        $ext = new MoneyExtension();
        $ext->load([['currency' => 'GBP']], $container);

        $definition = $container->getDefinition(MoneyType::class);
        self::assertSame([['type_name' => 'money']], $definition->getTag('doctrine.dbal.type'));
        self::assertSame('GBP', $container->getParameterBag()->resolveValue($definition->getArgument(0)));
    }
}
