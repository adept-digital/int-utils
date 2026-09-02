<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Benchmarks;

/**
 * Ensures the PHP worker matches production: no assertion codegen, OPcache on, Xdebug off.
 */
trait RequiresProductionRuntime
{
    public static function requireProductionRuntime(): void
    {
        self::requireAssertionsDisabled();
        self::requireOpcacheEnabled();
        self::requireXdebugDisabled();
    }

    private static function requireAssertionsDisabled(): void
    {
        $assertions = (int) \ini_get('zend.assertions');
        if ($assertions !== -1) {
            throw new \RuntimeException(
                'Benchmarks require zend.assertions=-1 so assertion code is not generated '
                . "(got {$assertions}). Use phpbench.json.dist, which sets this via runner.php_config."
            );
        }
    }

    private static function requireOpcacheEnabled(): void
    {
        if (!\extension_loaded('Zend OPcache')) {
            throw new \RuntimeException(
                'Benchmarks require the Zend OPcache extension. Enable it and set opcache.enable=1 '
                . 'and opcache.enable_cli=1 (see phpbench.json.dist runner.php_config).'
            );
        }

        if (!self::iniFlag('opcache.enable') || !self::iniFlag('opcache.enable_cli')) {
            throw new \RuntimeException(
                'Benchmarks require OPcache for CLI (opcache.enable=1 and opcache.enable_cli=1), got enable='
                . \var_export(\ini_get('opcache.enable'), true)
                . ' enable_cli=' . \var_export(\ini_get('opcache.enable_cli'), true)
                . '. Use phpbench.json.dist, which sets these via runner.php_config.'
            );
        }
    }

    private static function requireXdebugDisabled(): void
    {
        if (!\extension_loaded('xdebug')) {
            return;
        }

        $mode = \strtolower(\trim((string) \ini_get('xdebug.mode')));
        $modes = \array_values(\array_filter(
            \array_map(\trim(...), \explode(',', $mode)),
            static fn (string $part): bool => $part !== '',
        ));
        if ($modes !== [] && $modes !== ['off']) {
            throw new \RuntimeException(
                'Benchmarks require Xdebug to be disabled (xdebug.mode=off), got '
                . \var_export(\ini_get('xdebug.mode'), true)
                . '. Use phpbench.json.dist, which sets this via runner.php_config.'
            );
        }
    }

    private static function iniFlag(string $name): bool
    {
        return \filter_var(\ini_get($name), FILTER_VALIDATE_BOOLEAN);
    }
}
