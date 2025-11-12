<?php

declare(strict_types=1);

namespace Spygar\CouplingDetector\NodeParser\PhpClass;

use Spygar\CouplingDetector\NodeParser\ExtractionException;
use PhpCsFixer\Tokenizer\Tokens;

/**
 * Extracts the class name from a file.
 *
 * @author    Spygar software pvt ltd
 * @copyright 2015 Spygar SAS (http://www.spygar.com)
 * @license   http://opensource.org/licenses/MIT MIT
 */
class ClassNameExtractor
{
    /**
     * @throws ExtractionException
     */
    public function extract(Tokens $tokens): string
    {
        $classyName = null;

        foreach ($tokens as $index => $token) {
            if ($token->isClassy()) {
                $classyIndex = $tokens->getNextNonWhitespace($index);
                $classyName = $tokens[$classyIndex]->getContent();
            }
        }

        if (null === $classyName) {
            throw new ExtractionException('No way to parse class name of this class');
        }

        return $classyName;
    }
}
