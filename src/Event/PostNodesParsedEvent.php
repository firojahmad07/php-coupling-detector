<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\Event;

use Spygar\CouplingDetector\Domain\NodeInterface;
use Symfony\Contracts\EventDispatcher\Event;

/**
 * Dispatched when all nodes have been parsed.
 *
 * @author  Spygar software pvt ltd
 * @license http://opensource.org/licenses/MIT MIT
 */
class PostNodesParsedEvent extends Event
{
    /** @var NodeInterface[] */
    private $nodes;

    /**
     * @param NodeInterface[] $nodes
     */
    public function __construct(array $nodes)
    {
        $this->nodes = $nodes;
    }

    /**
     * @return NodeInterface[]
     */
    public function getNodes(): array
    {
        return $this->nodes;
    }
}
