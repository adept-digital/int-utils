<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Benchmarks;

use PhpBench\Attributes as Bench;

#[Bench\BeforeClassMethods(['requireAssertionsDisabled', 'verify'])]
#[Bench\BeforeMethods('setUp')]
#[Bench\Groups(['algorithm', 'xxhash'])]
#[Bench\Revs(2000)]
final class XxHash64Bench
{
    use AssertsProductionAssertions;

    private const int PAYLOAD_SIZE = 1024;

    private string $payload;

    public static function verify(): void
    {
        $cases = [
            '',
            'a',
            'abc',
            \str_repeat('x', 15),
            \str_repeat('x', 16),
            \str_repeat('x', 31),
            \str_repeat('x', 32),
            \str_repeat('x', 33),
            \str_repeat('x', 36),
            \str_repeat('x', 40),
            \str_repeat('x', 63),
            \str_repeat('x', 64),
            self::payload(),
        ];

        foreach ($cases as $input) {
            $got = \sprintf('%016x', XxHash64::hash($input));
            $expected = \hash('xxh64', $input);
            if ($got !== $expected) {
                throw new \RuntimeException(
                    'XxHash64 digest mismatch for input of length ' . \strlen($input)
                    . " (got 0x{$got}, expected 0x{$expected})"
                );
            }
        }
    }

    public function setUp(): void
    {
        $this->payload = self::payload();
    }

    #[Bench\OutputTimeUnit('seconds')]
    #[Bench\OutputMode('throughput')]
    public function benchHash(): void
    {
        XxHash64::hash($this->payload);
    }

    private static function payload(): string
    {
        $block = '';
        for ($i = 0; $i < 256; $i++) {
            $block .= \chr($i);
        }

        return \str_repeat($block, self::PAYLOAD_SIZE / 256);
    }
}
