<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\Formatter;

use Spygar\CouplingDetector\Domain\ViolationInterface;
use Spygar\CouplingDetector\Event\PostNodesParsedEvent;
use Spygar\CouplingDetector\Event\NodeChecked;
use Spygar\CouplingDetector\Event\NodeParsedEvent;
use Spygar\CouplingDetector\Event\PreNodesParsedEvent;
use Spygar\CouplingDetector\Event\PreRulesCheckedEvent;
use Spygar\CouplingDetector\Event\RuleCheckedEvent;
use Spygar\CouplingDetector\Event\PostRulesCheckedEvent;

/**
 * Output the results really simply. Just the number of errors is displayed.
 * E/W
 * where E is the number of errors and W is the number of warnings
 *
 * @author  Spygar software pvt ltd
 * @license http://opensource.org/licenses/MIT MIT
 */
class SimpleFormatter extends AbstractFormatter
{
    /**
     * {@inheritdoc}
     */
    protected function outputPreNodesParsed(PreNodesParsedEvent $event): void
    {
    }

    /**
     * {@inheritdoc}
     */
    protected function outputNodeParsed(NodeParsedEvent $event): void
    {
    }

    /**
     * {@inheritdoc}
     */
    protected function outputPostNodesParsed(PostNodesParsedEvent $event): void
    {
    }

    /**
     * {@inheritdoc}
     */
    protected function outputPreRulesChecked(PreRulesCheckedEvent $event): void
    {
    }

    /**
     * {@inheritdoc}
     */
    protected function outputNodeChecked(NodeChecked $event): void
    {
    }

    /**
     * {@inheritdoc}
     */
    protected function outputRuleChecked(RuleCheckedEvent $event): void
    {
    }

    /**
     * {@inheritdoc}
     */
    protected function outputPostRulesChecked(PostRulesCheckedEvent $event): void
    {
        $errorCount = 0;
        $warningCount = 0;

        foreach ($event->getViolations() as $violation) {
            if (ViolationInterface::TYPE_ERROR === $violation->getType()) {
                $errorCount++;
            } else {
                $warningCount++;
            }
        }

        echo sprintf("%d/%d", $errorCount, $warningCount);
    }
}
