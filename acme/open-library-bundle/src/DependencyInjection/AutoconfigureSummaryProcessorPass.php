<?php

namespace Acme\OpenLibraryBundle\DependencyInjection;

use Acme\OpenLibraryBundle\SummaryProcessorInterface;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class AutoconfigureSummaryProcessorPass implements CompilerPassInterface
{

    /**
     * @inheritDoc
     */
    public function process(ContainerBuilder $container): void
    {
        $container->registerForAutoconfiguration(SummaryProcessorInterface::class)
            ->addTag('acme_open_library.summary_processor');
    }
}
