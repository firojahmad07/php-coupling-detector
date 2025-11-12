<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\Formatter\Console;

use Spygar\CouplingDetector\Domain\RuleInterface;
use Spygar\CouplingDetector\Event\PostNodesParsedEvent;
use Spygar\CouplingDetector\Event\NodeChecked;
use Spygar\CouplingDetector\Event\NodeParsedEvent;
use Spygar\CouplingDetector\Event\PreNodesParsedEvent;
use Spygar\CouplingDetector\Event\PreRulesCheckedEvent;
use Spygar\CouplingDetector\Event\RuleCheckedEvent;
use Spygar\CouplingDetector\Event\PostRulesCheckedEvent;
use Spygar\CouplingDetector\Formatter\AbstractFormatter;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Output the results as pretty text in the console.
 *
 * @author  Spygar software pvt ltd
 * @license http://opensource.org/licenses/MIT MIT
 */
class PrettyFormatter extends AbstractFormatter
{
    /** @var OutputInterface */
    private $output;

    /** @var bool */
    private $verbose;

    public function __construct(OutputInterface $output, bool $verbose = false)
    {
        $this->output = $output;
        $this->verbose = $verbose;
    }

    /**
     * {@inheritdoc}
     */
    protected function outputPreNodesParsed(PreNodesParsedEvent $event): void
    {
        $this->output->writeln(sprintf('Parsing %s nodes<blink>...</blink>', $this->nodeCount));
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
        $this->output->writeln(sprintf('Checking %s rules<blink>...</blink>', $this->ruleCount));
    }

    /**
     * {@inheritdoc}
     */
    protected function outputNodeChecked(NodeChecked $event): void
    {
        if (null === $event->getViolation()) {
            return;
        }

        $rule = $event->getRule();
        $node = $event->getNode();
        $violation = $event->getViolation();

        $errorType = RuleInterface::TYPE_DISCOURAGED === $rule->getType() ? 'warning' : 'error';

        $msg = !$this->verbose ?
            sprintf(
                'Node <comment>%s</comment> does not respect the rule <comment>%s</comment> because of the tokens:',
                $node->getSubject(),
                $rule->getSubject()
            ) :
            sprintf(<<<MSG
Node <comment>%s</comment> does not respect the rule <comment>%s</comment>:
    * filepath: %s
    * type: %s
    * description: %s
    * requirements: %s
The following tokens are wrong:
MSG
                ,
                $node->getSubject(),
                $rule->getSubject(),
                $node->getFilepath(),
                $rule->getType(),
                $rule->getDescription() ?: 'N/A',
                implode(', ', $rule->getRequirements())
            );

        $this->output->writeln('');
        $this->output->writeln($msg);
        foreach ($violation->getTokenViolations() as $token) {
            $this->output->writeln(sprintf('    * <%s>%s</%s>', $errorType, $token, $errorType));
        }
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
        $this->output->writeln('');
        $this->output->writeln('');

        if (0 === $this->violationsCount) {
            $this->output->write('<passed-bg>No coupling issues found </passed-bg>');
            $this->output->write("<passed-bg>\xE2\x9C\x94</passed-bg>");
            $this->output->write("<passed-bg>\xF0\x9F\x98\x83</passed-bg>");
            $this->output->writeln("<passed-bg>\xF0\x9F\x8D\xBB</passed-bg>");
        } else {
            $this->output->write(
                sprintf('<broken-bg>%d coupling issues found </broken-bg>', $this->violationsCount)
            );
            $this->output->write("<broken-bg>\xE2\x9C\x96</broken-bg>");
            $this->output->write("<broken-bg>\xF0\x9F\x98\xA5</broken-bg>");
            $this->output->writeln("<broken-bg>\xF0\x9F\x8D\x86</broken-bg>");
        }
    }
}
