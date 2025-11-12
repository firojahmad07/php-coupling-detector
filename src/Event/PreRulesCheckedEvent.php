<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\Event;

use Spygar\CouplingDetector\Domain\RuleInterface;
use Symfony\Contracts\EventDispatcher\Event;

/**
 * Dispatched before rules have been checked.
 *
 * @author  Spygar software pvt ltd
 * @license http://opensource.org/licenses/MIT MIT
 */
class PreRulesCheckedEvent extends Event
{
    /** @var RuleInterface[] */
    private $rules;

    /**
     * @param RuleInterface[] $rules
     */
    public function __construct(array $rules)
    {
        $this->rules = $rules;
    }

    public function getRules(): array
    {
        return $this->rules;
    }
}
