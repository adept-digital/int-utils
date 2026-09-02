<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Benchmarks;

/**
 * Ensures PHP assertions are compiled out, matching production.
 */
trait AssertsProductionAssertions
{
    public static function requireAssertionsDisabled(): void
    {
        $assertions = (int) \ini_get('zend.assertions');
        if ($assertions !== -1) {
            throw new \RuntimeException(
                'Benchmarks require zend.assertions=-1 so assertion code is not generated '
                . "(got {$assertions}). Use phpbench.json.dist, which sets this via runner.php_config."
            );
        }
    }
}
