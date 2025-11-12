<?php

namespace spec\Spygar\CouplingDetector\NodeParser;

use Spygar\CouplingDetector\Domain\Node;
use Spygar\CouplingDetector\Domain\NodeInterface;
use PhpSpec\ObjectBehavior;
use Prophecy\Argument;

class PhpClassNodeParserSpec extends ObjectBehavior
{
    function it_is_initializable()
    {
        $this->shouldHaveType('Spygar\CouplingDetector\NodeParser\PhpClassNodeParser');
    }

    function it_extracts_use_statements_from_a_class()
    {
        $file = new \SplFileInfo(__FILE__);
        $expectedNode = new Node(
            array(
                'Spygar\CouplingDetector\Domain\Node',
                'Spygar\CouplingDetector\Domain\NodeInterface',
                'PhpSpec\ObjectBehavior',
                'Prophecy\Argument'
            ),
            'spec\Spygar\CouplingDetector\NodeParser\PhpClassNodeParserSpec',
            __FILE__,
            NodeInterface::TYPE_PHP_USE
        );

        $this->parse($file)->shouldBeLikeExpectedNode($expectedNode);
    }

    function it_throws_an_exception_if_the_file_does_not_exists()
    {
        $file = new \SplFileInfo('does/not/exist');

        $this->shouldThrow(\Exception::class)->during('parse', [$file]);
    }

    public function getMatchers(): array
    {
        return array(
            'beLikeExpectedNode' => function ($subject, $expected) {
                return
                    $subject->getTokens() === $expected->getTokens() &&
                    $subject->getSubject() === $expected->getSubject() &&
                    $subject->getFilePath() === $expected->getFilePath() &&
                    $subject->getType() === $expected->getType();
            },
        );
    }
}
