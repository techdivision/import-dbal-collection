<?php

/**
 * TechDivision\Import\Dbal\Collection\Repositories\Finders\CoreConfigDataFinderTest
 *
 * PHP version 7
 *
 * @author    MET <met@techdivision.com>
 * @copyright 2026 TechDivision GmbH <info@techdivision.com>
 * @license   https://opensource.org/licenses/MIT
 * @link      https://github.com/techdivision/import-dbal-collection
 * @link      http://www.techdivision.com
 */

namespace TechDivision\Import\Dbal\Collection\Repositories\Finders;

use Doctrine\Common\Collections\Collection;
use PHPUnit\Framework\TestCase;
use TechDivision\Import\Dbal\Configuration\ConfigurationInterface;

/**
 * Test class for the URL building of the core config data finder.
 *
 * @author    MET <met@techdivision.com>
 * @copyright 2026 TechDivision GmbH <info@techdivision.com>
 * @license   https://opensource.org/licenses/MIT
 * @link      https://github.com/techdivision/import-dbal-collection
 * @link      http://www.techdivision.com
 */
class CoreConfigDataFinderTest extends TestCase
{
    /**
     * Exposes the protected URL builder.
     *
     * @return CoreConfigDataFinder
     */
    private function createFinder(): CoreConfigDataFinder
    {
        return new class(
            'key',
            'pk',
            'entity',
            $this->createMock(ConfigurationInterface::class),
            $this->createMock(Collection::class)
        ) extends CoreConfigDataFinder {
            public function buildUrlForTest(string $magentoDomain): string
            {
                return $this->buildApiUrl($magentoDomain);
            }
        };
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function domainProvider(): array
    {
        $expected = 'https://shop.example.com/rest/all/V1/pacemakerImport/config/getAll';

        return [
            'without trailing slash' => ['https://shop.example.com', $expected],
            'with trailing slash' => ['https://shop.example.com/', $expected],
            'with multiple trailing slashes' => ['https://shop.example.com//', $expected],
        ];
    }

    /**
     * The url must contain the configured host. Before the fix the host was dropped and a relative url was built.
     *
     * @dataProvider domainProvider
     */
    public function testBuildApiUrlContainsDomainAndRestPath(string $magentoDomain, string $expected): void
    {
        $this->assertSame($expected, $this->createFinder()->buildUrlForTest($magentoDomain));
    }
}
