<?php

namespace Tapomix\Doctrine\Behaviors\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('tapomix_doctrine_behaviors');

        $treeBuilder->getRootNode()
            ->children()
                ->arrayNode('sluggable')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('separator')
                            ->defaultValue('-')
                        ->end()
                    ->end()
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
