<?php

declare(strict_types=1);

namespace Acriss\Bridge\Symfony;

use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

class AcrissCodeBundle extends AbstractBundle
{
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import(__DIR__.'/../../../../config/services.yaml');
    }

    public function getPath(): string
    {
        return \dirname(__DIR__, 4);
    }
}
