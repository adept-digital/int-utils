<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils;

/**
 * Common 32-bit integer operations.
 */
final class Int32
{
    /**
     * The number of bits in the integer type.
     */
    public const int BITS = 32;

    /**
     * The signed minimum for the integer type.
     */
    public const int MIN = -2_147_483_648;

    /**
     * The signed maximum for the integer type.
     */
    public const int MAX = 2_147_483_647;

    /**
     * Get the least significant 32 bits of an integer.
     */
    private const int LSB_MASK = 0xFFFF_FFFF;

    /**
     * Get the remainder of dividing a number by the number of bits.
     */
    private const int MODULO_BITS_MASK = self::BITS - 1;

    /**
     * CLZ lookup table.
     */
    private const array CLZ_LOOKUP = [
        32, 31, 30, 30, 29, 29, 29, 29,
        28, 28, 28, 28, 28, 28, 28, 28,
        27, 27, 27, 27, 27, 27, 27, 27,
        27, 27, 27, 27, 27, 27, 27, 27,
        26, 26, 26, 26, 26, 26, 26, 26,
        26, 26, 26, 26, 26, 26, 26, 26,
        26, 26, 26, 26, 26, 26, 26, 26,
        26, 26, 26, 26, 26, 26, 26, 26,
        25, 25, 25, 25, 25, 25, 25, 25,
        25, 25, 25, 25, 25, 25, 25, 25,
        25, 25, 25, 25, 25, 25, 25, 25,
        25, 25, 25, 25, 25, 25, 25, 25,
        25, 25, 25, 25, 25, 25, 25, 25,
        25, 25, 25, 25, 25, 25, 25, 25,
        25, 25, 25, 25, 25, 25, 25, 25,
        25, 25, 25, 25, 25, 25, 25, 25,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
        24, 24, 24, 24, 24, 24, 24, 24,
    ];

    /**
     * CTZ lookup table.
     */
    private const array CTZ_LOOKUP = [
        32, 0, 1, 26, 2, 23, 27, 0,
        3, 16, 24, 30, 28, 11, 0, 13,
        4, 7, 17, 0, 25, 22, 31, 15,
        29, 10, 12, 6, 0, 21, 14, 9,
        5, 20, 8, 19, 18,
    ];

    /**
     * POPCNT lookup table.
     */
    private const array POPCNT_LOOKUP = [
        0, 1, 1, 2, 1, 2, 2, 3, 1, 2, 2, 3, 2, 3, 3, 4,
        1, 2, 2, 3, 2, 3, 3, 4, 2, 3, 3, 4, 3, 4, 4, 5,
        1, 2, 2, 3, 2, 3, 3, 4, 2, 3, 3, 4, 3, 4, 4, 5,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        1, 2, 2, 3, 2, 3, 3, 4, 2, 3, 3, 4, 3, 4, 4, 5,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        3, 4, 4, 5, 4, 5, 5, 6, 4, 5, 5, 6, 5, 6, 6, 7,
        1, 2, 2, 3, 2, 3, 3, 4, 2, 3, 3, 4, 3, 4, 4, 5,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        3, 4, 4, 5, 4, 5, 5, 6, 4, 5, 5, 6, 5, 6, 6, 7,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        3, 4, 4, 5, 4, 5, 5, 6, 4, 5, 5, 6, 5, 6, 6, 7,
        3, 4, 4, 5, 4, 5, 5, 6, 4, 5, 5, 6, 5, 6, 6, 7,
        4, 5, 5, 6, 5, 6, 6, 7, 5, 6, 6, 7, 6, 7, 7, 8,
    ];

    /**
     * Addition with wrap-around on overflow.
     */
    public static function add(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::extend($a + $b);
    }

    /**
     * Subtraction with wrap-around on overflow.
     */
    public static function sub(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::extend($a - $b);
    }

    /**
     * Multiplication with wrap-around on overflow.
     */
    public static function mul(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::extend($a * $b);
    }

    /**
     * Signed division.
     *
     * Provided for completeness.
     */
    public static function div_s(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return \intdiv($a, $b);
    }

    /**
     * Unsigned division.
     */
    public static function div_u(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::extend(\intdiv(self::wrap($a), self::wrap($b)));
    }

    /**
     * Signed modulo operation.
     *
     * Provided for completeness.
     */
    public static function rem_s(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return $a % $b;
    }

    /**
     * Unsigned modulo operation.
     */
    public static function rem_u(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::extend(self::wrap($a) % self::wrap($b));
    }

    /**
     * Equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function eq(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) ($a === $b);
    }

    /**
     * Equals zero comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function eqz(int $a): int
    {
        \assert(self::isValid($a), self::rangeException());

        return (int) ($a === 0);
    }

    /**
     * Not equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function ne(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) ($a !== $b);
    }

    /**
     * Signed less than comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function lt_s(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) ($a < $b);
    }

    /**
     * Unsigned less than comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     *
     * @todo Can this be done without branching?
     */
    public static function lt_u(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) (($a & self::MIN) === ($b & self::MIN) ? $a < $b : $a > $b);
    }

    /**
     * Signed less than or equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function le_s(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) ($a <= $b);
    }

    /**
     * Unsigned less than or equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     *
     * @todo Can this be done without branching?
     */
    public static function le_u(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) (($a & self::MIN) === ($b & self::MIN) ? $a <= $b : $a >= $b);
    }

    /**
     * Signed greater than comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function gt_s(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) ($a > $b);
    }

    /**
     * Unsigned greater than comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     *
     * @todo Can this be done without branching?
     */
    public static function gt_u(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) (($a & self::MIN) === ($b & self::MIN) ? $a > $b : $a < $b);
    }

    /**
     * Signed greater than or equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function ge_s(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) ($a >= $b);
    }

    /**
     * Unsigned greater than or equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     *
     * @todo Can this be done without branching?
     */
    public static function ge_u(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return (int) (($a & self::MIN) === ($b & self::MIN) ? $a >= $b : $a <= $b);
    }

    /**
     * Bitwise AND.
     *
     * Provided for completeness.
     */
    public static function and(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return $a & $b;
    }

    /**
     * Bitwise OR.
     *
     * Provided for completeness.
     */
    public static function or(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return $a | $b;
    }

    /**
     * Bitwise XOR.
     *
     * Provided for completeness.
     */
    public static function xor(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return $a ^ $b;
    }

    /**
     * Shift left.
     *
     * Shift amount truncated to 0 to 32 range.
     */
    public static function shl(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::extend($a << ($b & self::MODULO_BITS_MASK));
    }

    /**
     * Signed/arithmetic shift right.
     *
     * Shift amount truncated to 0 to 32 range.
     */
    public static function shr_s(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return $a >> ($b & self::MODULO_BITS_MASK);
    }

    /**
     * Unsigned/logical shift right.
     *
     * Shift amount truncated to 0 to 32 range.
     */
    public static function shr_u(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::extend(self::wrap($a) >> ($b & self::MODULO_BITS_MASK));
    }

    /**
     * Bitwise left rotation.
     *
     * Rotation amount truncated to 0 to 32 range.
     */
    public static function rotl(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::shl($a, $b) | self::shr_u($a, self::BITS - ($b & self::MODULO_BITS_MASK));
    }

    /**
     * Bitwise right rotation.
     *
     * Rotation amount truncated to 0 to 32 range.
     */
    public static function rotr(int $a, int $b): int
    {
        \assert(self::isValid($a), self::rangeException());
        \assert(self::isValid($b), self::rangeException());

        return self::shr_u($a, $b) | self::shl($a, self::BITS - ($b & self::MODULO_BITS_MASK));
    }

    /**
     * Count leading zero bits.
     *
     * @see https://www.state-machine.com/fast-deterministic-and-portable-clz
     */
    public static function clz(int $a): int
    {
        \assert(self::isValid($a), self::rangeException());

        $a = self::wrap($a);

        if ($a >= (1 << 16)) {
            if ($a >= (1 << 24)) {
                $n = 24;
            } else {
                $n = 16;
            }
        } else {
            if ($a >= (1 << 8)) {
                $n = 8;
            } else {
                $n = 0;
            }
        }

        return self::CLZ_LOOKUP[$a >> $n] - $n;
    }

    /**
     * Count trailing zero bits.
     *
     * @see https://graphics.stanford.edu/~seander/bithacks.html#ZerosOnRightModLookup
     */
    public static function ctz(int $a): int
    {
        \assert(self::isValid($a), self::rangeException());

        return self::CTZ_LOOKUP[(-$a & $a) % 37];
    }

    /**
     * Population count (count one bits).
     *
     * @see `Hacker's Delight` Chapter 5.
     */
    public static function popcnt(int $a): int
    {
        \assert(self::isValid($a), self::rangeException());

        return (
            self::POPCNT_LOOKUP[$a & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 8 & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 16 & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 24 & 0xFF]
        );
    }

    /**
     * Extend the sign of the least significant 8 bits. The result is in the
     * range of a signed 8-bit integer.
     *
     * @param int $a
     *
     * @return int
     */
    public static function extend8_s(int $a): int
    {
        \assert(self::isValid($a), self::rangeException());

        return $a << 56 >> 56;
    }

    /**
     * Extend the sign of the least significant 16 bits. The result is in the
     * range of a signed 16-bit integer.
     *
     * @param int $a
     *
     * @return int
     */
    public static function extend16_s(int $a): int
    {
        \assert(self::isValid($a), self::rangeException());

        return $a << 48 >> 48;
    }

    /**
     * Extend the sign of the least significant 32 bits. The result is in the
     * range of a signed 32-bit integer.
     */
    private static function extend(int $a): int
    {
        return $a << self::BITS >> self::BITS;
    }

    /**
     * Unset the most significant 32 bits on an integer, leaving the least
     * significant 32 bits. The result is in the range of an unsigned 32-bit
     * integer.
     */
    private static function wrap(int $a): int
    {
        return $a & self::LSB_MASK;
    }

    /**
     * Check if an integer is in the range of a 32-bit integer.
     */
    private static function isValid(int $a): bool
    {
        return $a >= self::MIN && $a <= self::MAX;
    }

    /**
     * Create a range exception.
     *
     * @return \RangeException
     */
    private static function rangeException(): \RangeException
    {
        return new \RangeException('32-bit integers must be >= -2,147,483,648 and <= 2,147,483,647');
    }
}