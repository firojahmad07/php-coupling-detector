<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\NodeParser;

use Spygar\CouplingDetector\Domain\NodeInterface;

/**
 * Creates a node from a file by parsing its tokens.
 *
 * @author  Spygar software pvt ltd
 * @license http://opensource.org/licenses/MIT MIT
 */
interface NodeParserInterface
{
    /**
     * @throws ExtractionException
     */
    public function parse(\SplFileInfo $file): NodeInterface;
}
