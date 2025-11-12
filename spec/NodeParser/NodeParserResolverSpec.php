<?php

namespace spec\Spygar\CouplingDetector\NodeParser;

use PhpSpec\ObjectBehavior;

class NodeParserResolverSpec extends ObjectBehavior
{
    function it_resolves_php_files()
    {
        $file = new \SplFileInfo(__FILE__);
        $this->resolve($file)->shouldReturnAnInstanceOf('Spygar\CouplingDetector\NodeParser\PhpClassNodeParser');
    }

    function it_does_not_resolve_non_supported_files()
    {
        $file = new \SplFileInfo(__DIR__ . '/../../../../composer.json');
        $this->resolve($file)->shouldReturn(null);
    }
}
