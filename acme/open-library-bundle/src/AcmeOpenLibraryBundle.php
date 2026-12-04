<?php
// src/AcmeOpenLibraryBundle.php
namespace Acme\OpenLibraryBundle;

use Acme\OpenLibraryBundle\DependencyInjection\AutoconfigureSummaryProcessorPass;
use Acme\OpenLibraryBundle\DependencyInjection\SummaryProcessorPass;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Kernel\AbstractBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

final class AcmeOpenLibraryBundle extends AbstractBundle
{
    public function loadExtension(
        array $config,
        ContainerConfigurator $container,
        ContainerBuilder $builder,
    ): void {
        $container->import('../config/services.php');
        $container->services()
            ->get('acme_open_library.http_client')
            ->args([[
                'base_uri' => $config['base_uri'],
                'headers' => ['User-Agent' => $config['user_agent']],
                'timeout' => $config['timeout'],
            ]]);

        $container->registerForAutoconfiguration(SummaryProcessorInterface::class)
            ->addTag('acme_open_library.summary_processor');

        $container->parameters()->set('acme_open_library.processors', $config['processors']);
    }

    public function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(new SummaryProcessorPass());
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->stringNode('user_agent')
                    ->isRequired()
                    ->cannotBeEmpty()
                ->end()
                ->stringNode('base_uri')
                    ->defaultValue('https://openlibrary.org/')
                ->end()
                ->floatNode('timeout')
                    ->min(0)
                    ->defaultValue(5.0)
                ->end()
                ->arrayNode('processors')
                    ->stringPrototype()->end()
                    ->defaultValue([StripTagsProcessor::class])
                ->end()
            ->end();
    }
}
