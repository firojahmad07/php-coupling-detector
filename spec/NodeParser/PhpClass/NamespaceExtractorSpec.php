<?php

namespace spec\Spygar\CouplingDetector\NodeParser\PhpClass;

use PhpSpec\ObjectBehavior;
use Prophecy\Argument;
use PhpCsFixer\Tokenizer\Tokens;

class NamespaceExtractorSpec extends ObjectBehavior
{
    function it_is_initializable()
    {
        $this->shouldHaveType('Spygar\CouplingDetector\NodeParser\PhpClass\NamespaceExtractor');
    }

    function it_extracts_the_class_namespace()
    {
        $content = <<<EOF
<?php

namespace Pim\Bundle\CatalogBundle\Model;

use Pim\Bundle\TranslationBundle\Entity\TranslatableInterface;
use Pim\Bundle\VersioningBundle\Model\VersionableInterface;

/**
 * Family interface
 *
 * @author    Spygar software pvt ltd
 * @copyright 2014 Spygar SAS (http://www.spygar.com)
 * @license   http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 */
interface FamilyInterface extends TranslatableInterface, ReferableInterface, VersionableInterface
{
}
EOF;
        $tokens = Tokens::fromCode($content);
        $this->extract($tokens)->shouldReturn('Pim\Bundle\CatalogBundle\Model');
    }

    function it_throws_an_exception_when_class_name_cannot_be_extracted()
    {
        $tokens = Tokens::fromCode('');
        $this->shouldThrow('Spygar\CouplingDetector\NodeParser\ExtractionException')->duringExtract($tokens);
    }
}
