<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\Console;

use Spygar\CouplingDetector\Console\Command\DetectCommand;
use Spygar\CouplingDetector\Console\Command\ListUnusedRequirementsCommand;
use Spygar\CouplingDetector\CouplingDetector;
use Symfony\Component\Console\Application as BaseApplication;

/**
 * @author    Spygar software pvt ltd
 * @copyright 2015 Spygar SAS (http://www.spygar.com)
 * @license   http://opensource.org/licenses/MIT MIT
 */
class Application extends BaseApplication
{
    /**
     * Constructor.
     */
    public function __construct()
    {
        error_reporting(-1);
        parent::__construct('Spygar coupling detector', CouplingDetector::VERSION);
        $this->add(new DetectCommand());
        $this->add(new ListUnusedRequirementsCommand());
    }
}
