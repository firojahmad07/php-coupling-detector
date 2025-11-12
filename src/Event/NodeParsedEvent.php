<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\Event;

use Spygar\CouplingDetector\Domain\NodeInterface;
use Symfony\Contracts\EventDispatcher\Event;

/**
 * Dispatched when a node has been parsed.
 *
 * @author  Spygar software pvt ltd
 * @license http://opensource.org/licenses/MIT MIT
 */
class NodeParsedEvent extends Event
{
    /** @var NodeInterface */
    private $node;

    public function __construct(NodeInterface $node)
    {
        $this->node = $node;
    }

    public function getNode(): NodeInterface
    {
        return $this->node;
    }
}
