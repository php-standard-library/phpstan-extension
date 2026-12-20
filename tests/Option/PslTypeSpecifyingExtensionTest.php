<?php declare(strict_types = 1);

namespace Psl\PHPStan\Option;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use PHPStan\Testing\TypeInferenceTestCase;
use PHPUnit\Framework\Assert;
use function sprintf;

class PslTypeSpecifyingExtensionTest extends TypeInferenceTestCase
{

	/**
	 * @return iterable<mixed>
	 */
	public function dataFileAsserts(): iterable
	{
		yield from $this->gatherAssertTypes(__DIR__ . '/data/filter.php');

		if (!InstalledVersions::satisfies(new VersionParser(), 'phpstan/phpstan', '>=2.1.18')) {
			return;
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/variance.php');
	}

	/**
	 * @dataProvider dataFileAsserts
	 * @param mixed ...$args
	 */
	public function testFileAsserts(
		string $assertType,
		string $file,
		...$args
	): void
	{
		if (!InstalledVersions::satisfies(new VersionParser(), 'php-standard-library/php-standard-library', '>=2.2.0')) {
			Assert::markTestSkipped(sprintf('Option component is not available in current php-standard-library/php-standard-library installed version'));
		}

		$this->assertFileAsserts($assertType, $file, ...$args);
	}

	/***
	 * @return string[]
	 */
	public static function getAdditionalConfigFiles(): array
	{
		return [__DIR__ . '/../../extension.neon'];
	}

}
