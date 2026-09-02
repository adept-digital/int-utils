<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Benchmarks;

use AdeptDigital\IntUtils\Int64;

/**
 * XXH64 using {@see Int64} wrapping arithmetic.
 *
 * @see https://github.com/Cyan4973/xxHash/blob/dev/doc/xxhash_spec.md
 */
final class XxHash64
{
    /** @var int 0x9E3779B185EBCA87 as a signed 64-bit int */
    private const int PRIME64_1 = -7_046_029_288_634_856_825;

    /** @var int 0xC2B2AE3D27D4EB4F as a signed 64-bit int */
    private const int PRIME64_2 = -4_417_276_706_812_531_889;

    /** @var int 0x165667B19E3779F9 */
    private const int PRIME64_3 = 1_609_587_929_392_839_161;

    /** @var int 0x85EBCA77C2B2AE63 as a signed 64-bit int */
    private const int PRIME64_4 = -8_796_714_831_421_723_037;

    /** @var int 0x27D4EB2F165667C5 */
    private const int PRIME64_5 = 2_870_177_450_012_600_261;

    /**
     * @return int Digest as a signed 64-bit int (same bits as unsigned XXH64)
     */
    public static function hash(string $input, int $seed = 0): int
    {
        $length = \strlen($input);
        $offset = 0;

        if ($length >= 32) {
            $acc1 = Int64::add(Int64::add($seed, self::PRIME64_1), self::PRIME64_2);
            $acc2 = Int64::add($seed, self::PRIME64_2);
            $acc3 = $seed;
            $acc4 = Int64::sub($seed, self::PRIME64_1);

            $limit = $length - 32;
            do {
                $acc1 = self::round($acc1, self::readLane($input, $offset));
                $acc2 = self::round($acc2, self::readLane($input, $offset + 8));
                $acc3 = self::round($acc3, self::readLane($input, $offset + 16));
                $acc4 = self::round($acc4, self::readLane($input, $offset + 24));
                $offset += 32;
            } while ($offset <= $limit);

            $acc = Int64::add(
                Int64::add(Int64::rotl($acc1, 1), Int64::rotl($acc2, 7)),
                Int64::add(Int64::rotl($acc3, 12), Int64::rotl($acc4, 18)),
            );
            $acc = self::mergeAccumulator($acc, $acc1);
            $acc = self::mergeAccumulator($acc, $acc2);
            $acc = self::mergeAccumulator($acc, $acc3);
            $acc = self::mergeAccumulator($acc, $acc4);
        } else {
            $acc = Int64::add($seed, self::PRIME64_5);
        }

        $acc = Int64::add($acc, $length);

        $limit = $length - 8;
        while ($offset <= $limit) {
            $acc = Int64::xor($acc, self::round(0, self::readLane($input, $offset)));
            $acc = Int64::mul(Int64::rotl($acc, 27), self::PRIME64_1);
            $acc = Int64::add($acc, self::PRIME64_4);
            $offset += 8;
        }

        if ($offset <= $length - 4) {
            $acc = Int64::xor($acc, Int64::mul(self::readU32($input, $offset), self::PRIME64_1));
            $acc = Int64::mul(Int64::rotl($acc, 23), self::PRIME64_2);
            $acc = Int64::add($acc, self::PRIME64_3);
            $offset += 4;
        }

        while ($offset < $length) {
            $acc = Int64::xor($acc, Int64::mul(\ord($input[$offset]), self::PRIME64_5));
            $acc = Int64::mul(Int64::rotl($acc, 11), self::PRIME64_1);
            $offset++;
        }

        $acc = Int64::xor($acc, Int64::shr_u($acc, 33));
        $acc = Int64::mul($acc, self::PRIME64_2);
        $acc = Int64::xor($acc, Int64::shr_u($acc, 29));
        $acc = Int64::mul($acc, self::PRIME64_3);

        return Int64::xor($acc, Int64::shr_u($acc, 32));
    }

    private static function round(int $acc, int $lane): int
    {
        $acc = Int64::add($acc, Int64::mul($lane, self::PRIME64_2));
        $acc = Int64::rotl($acc, 31);

        return Int64::mul($acc, self::PRIME64_1);
    }

    private static function mergeAccumulator(int $acc, int $accN): int
    {
        $acc = Int64::xor($acc, self::round(0, $accN));
        $acc = Int64::mul($acc, self::PRIME64_1);

        return Int64::add($acc, self::PRIME64_4);
    }

    private static function readLane(string $input, int $offset): int
    {
        return Int64::or(
            self::readU32($input, $offset),
            Int64::shl(self::readU32($input, $offset + 4), 32),
        );
    }

    private static function readU32(string $input, int $offset): int
    {
        return Int64::or(
            Int64::or(
                \ord($input[$offset]),
                Int64::shl(\ord($input[$offset + 1]), 8),
            ),
            Int64::or(
                Int64::shl(\ord($input[$offset + 2]), 16),
                Int64::shl(\ord($input[$offset + 3]), 24),
            ),
        );
    }
}
