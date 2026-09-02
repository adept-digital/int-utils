<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Benchmarks;

use AdeptDigital\IntUtils\Int32;

/**
 * XXH32 using {@see Int32} wrapping arithmetic.
 *
 * @see https://github.com/Cyan4973/xxHash/blob/dev/doc/xxhash_spec.md
 */
final class XxHash32
{
    /** @var int 0x9E3779B1 as a signed 32-bit int */
    private const int PRIME32_1 = -1_640_531_535;

    /** @var int 0x85EBCA77 as a signed 32-bit int */
    private const int PRIME32_2 = -2_048_144_777;

    /** @var int 0xC2B2AE3D as a signed 32-bit int */
    private const int PRIME32_3 = -1_028_477_379;

    /** @var int 0x27D4EB2F */
    private const int PRIME32_4 = 0x27D4_EB2F;

    /** @var int 0x165667B1 */
    private const int PRIME32_5 = 0x1656_67B1;

    /**
     * @param int $seed Seed in signed 32-bit range
     *
     * @return int Digest in signed 32-bit range
     */
    public static function hash(string $input, int $seed = 0): int
    {
        $length = \strlen($input);
        $offset = 0;

        if ($length >= 16) {
            $acc1 = Int32::add(Int32::add($seed, self::PRIME32_1), self::PRIME32_2);
            $acc2 = Int32::add($seed, self::PRIME32_2);
            $acc3 = $seed;
            $acc4 = Int32::sub($seed, self::PRIME32_1);

            $limit = $length - 16;
            do {
                $acc1 = self::round($acc1, self::readLane($input, $offset));
                $acc2 = self::round($acc2, self::readLane($input, $offset + 4));
                $acc3 = self::round($acc3, self::readLane($input, $offset + 8));
                $acc4 = self::round($acc4, self::readLane($input, $offset + 12));
                $offset += 16;
            } while ($offset <= $limit);

            $acc = Int32::add(
                Int32::add(Int32::rotl($acc1, 1), Int32::rotl($acc2, 7)),
                Int32::add(Int32::rotl($acc3, 12), Int32::rotl($acc4, 18)),
            );
        } else {
            $acc = Int32::add($seed, self::PRIME32_5);
        }

        $acc = Int32::add($acc, $length << Int32::BITS >> Int32::BITS);

        $limit = $length - 4;
        while ($offset <= $limit) {
            $acc = Int32::add($acc, Int32::mul(self::readLane($input, $offset), self::PRIME32_3));
            $acc = Int32::mul(Int32::rotl($acc, 17), self::PRIME32_4);
            $offset += 4;
        }

        while ($offset < $length) {
            $acc = Int32::add($acc, Int32::mul(\ord($input[$offset]), self::PRIME32_5));
            $acc = Int32::mul(Int32::rotl($acc, 11), self::PRIME32_1);
            $offset++;
        }

        $acc = Int32::xor($acc, Int32::shr_u($acc, 15));
        $acc = Int32::mul($acc, self::PRIME32_2);
        $acc = Int32::xor($acc, Int32::shr_u($acc, 13));
        $acc = Int32::mul($acc, self::PRIME32_3);

        return Int32::xor($acc, Int32::shr_u($acc, 16));
    }

    private static function round(int $acc, int $lane): int
    {
        $acc = Int32::add($acc, Int32::mul($lane, self::PRIME32_2));
        $acc = Int32::rotl($acc, 13);

        return Int32::mul($acc, self::PRIME32_1);
    }

    private static function readLane(string $input, int $offset): int
    {
        return Int32::or(
            Int32::or(
                \ord($input[$offset]),
                Int32::shl(\ord($input[$offset + 1]), 8),
            ),
            Int32::or(
                Int32::shl(\ord($input[$offset + 2]), 16),
                Int32::shl(\ord($input[$offset + 3]), 24),
            ),
        );
    }
}
