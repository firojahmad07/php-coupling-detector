<?php

namespace spec\Spygar\CouplingDetector\NodeParser\PhpClass;

use PhpSpec\ObjectBehavior;
use PhpCsFixer\Tokenizer\Tokens;

class UseDeclarationsExtractorSpec extends ObjectBehavior
{
    function it_is_initializable()
    {
        $this->shouldHaveType('Spygar\CouplingDetector\NodeParser\PhpClass\UseDeclarationsExtractor');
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
        $this->extract($tokens)->shouldReturn(
            [
                'Pim\Bundle\TranslationBundle\Entity\TranslatableInterface',
                'Pim\Bundle\VersioningBundle\Model\VersionableInterface'
            ]
        );
    }

    function it_extracts_the_class_namespace_with_an_alias()
    {
        $content = <<<EOF
<?php

namespace Pim\Bundle\CatalogBundle\Model;

use Pim\Bundle\TranslationBundle\Entity\TranslatableInterface as AnAlias;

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

        $this->extract($tokens)->shouldReturn(['Pim\Bundle\TranslationBundle\Entity\TranslatableInterface']);
    }

    function it_ignores_multiple_usage_statement_in_one_line()
    {
        $content = <<<EOF
<?php

namespace Pim\Bundle\CatalogBundle\Model;

use Pim\Bundle\TranslationBundle\Entity\TranslatableInterface, Pim\Bundle\VersioningBundle\Model\VersionableInterface;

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
        $this->extract($tokens)->shouldReturn([]);
    }
}
