<?php

namespace Acme\OpenLibraryBundle\DependencyInjection;

use Acme\OpenLibraryBundle\SummaryProcessorInterface;
use Symfony\Component\DependencyInjection\Argument\IteratorArgument;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

class SummaryProcessorPass implements CompilerPassInterface
{

    /**
     * @inheritDoc
     */
    public function process(ContainerBuilder $container): void
    {
        $idsByClass = [];
        foreach ($container->findTaggedServiceIds('acme_open_library.summary_processor') as $id => $tags) {
            $class = $container->findDefinition($id)->getClass();
            $idsByClass[$container->getParameterBag()->resolveValue($class)] = $id;
        }

        $processors = [];
        foreach ($container->getParameter('acme_open_library.processors') as $class) {
            $processors[] = new Reference($idsByClass[$class]) ?? throw new \InvalidArgumentException(
                sprintf("Summary processor \"%s\" is not a tagged service. Available: \"%s\".",
                    $class, implode('", "', \array_keys($idsByClass)))
            );
        }

        $container->findDefinition('acme_open_library.client')
            ->setArgument('$processors', new IteratorArgument($processors));
    }
}
