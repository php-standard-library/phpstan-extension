<?php

declare(strict_types=1);

namespace PslOptionTest;

use Exception;
use Psl\Option;
use RuntimeException;

use function PHPStan\Testing\assertSuperType;

function covariance(): void
{
	assertSuperType('Psl\Option\Option<Exception>', Option\some(new RuntimeException()));
}
