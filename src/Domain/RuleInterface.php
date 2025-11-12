<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\Domain;

/**
 * Rule.
 *
 * @author  Spygar software pvt ltd
 * @license http://opensource.org/licenses/MIT MIT
 */
interface RuleInterface
{
    const TYPE_FORBIDDEN = 'forbidden';
    const TYPE_DISCOURAGED = 'discouraged';
    const TYPE_ONLY = 'only';

    public function getSubject(): string;

    public function getRequirements(): array;

    public function getType(): string;

    public function getDescription(): ?string;

    public function matches(NodeInterface $node): bool;

    public function getUnusedRequirements(array $nodes): array;
}
