<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Benchmarks;

use PhpBench\Attributes as Bench;

#[Bench\BeforeClassMethods(['requireAssertionsDisabled', 'verify'])]
#[Bench\BeforeMethods('setUp')]
#[Bench\Groups(['algorithm', 'xxhash'])]
#[Bench\Revs(2000)]
final class XxHash32Bench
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
            \str_repeat('x', 17),
            \str_repeat('x', 31),
            \str_repeat('x', 32),
            self::payload(),
        ];

        foreach ($cases as $input) {
            $got = XxHash32::hash($input) & 0xFFFF_FFFF;
            $expected = \hexdec(\hash('xxh32', $input));
            if ($got !== $expected) {
                throw new \RuntimeException(
                    'XxHash32 digest mismatch for input of length ' . \strlen($input)
                    . \sprintf(' (got 0x%08X, expected 0x%08X)', $got, $expected)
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
        XxHash32::hash($this->payload);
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
