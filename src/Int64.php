<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils;

/**
 * Common 64-bit integer operations.
 */
final class Int64
{
    /**
     * The number of bits in the integer type.
     */
    public const int BITS = 64;

    /**
     * The signed minimum for the integer type.
     */
    public const int MIN = \PHP_INT_MIN;

    /**
     * The signed maximum for the integer type.
     */
    public const int MAX = \PHP_INT_MAX;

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
        64, 63, 62, 62, 61, 61, 61, 61,
        60, 60, 60, 60, 60, 60, 60, 60,
        59, 59, 59, 59, 59, 59, 59, 59,
        59, 59, 59, 59, 59, 59, 59, 59,
        58, 58, 58, 58, 58, 58, 58, 58,
        58, 58, 58, 58, 58, 58, 58, 58,
        58, 58, 58, 58, 58, 58, 58, 58,
        58, 58, 58, 58, 58, 58, 58, 58,
        57, 57, 57, 57, 57, 57, 57, 57,
        57, 57, 57, 57, 57, 57, 57, 57,
        57, 57, 57, 57, 57, 57, 57, 57,
        57, 57, 57, 57, 57, 57, 57, 57,
        57, 57, 57, 57, 57, 57, 57, 57,
        57, 57, 57, 57, 57, 57, 57, 57,
        57, 57, 57, 57, 57, 57, 57, 57,
        57, 57, 57, 57, 57, 57, 57, 57,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
        56, 56, 56, 56, 56, 56, 56, 56,
    ];

    /**
     * CTZ lookup table.
     */
    private const array CTZ_LOOKUP = [
        64, 0, 1, 39, 2, 15, 40, 23,
        3, 12, 16, 59, 41, 19, 24, 54,
        4, 0, 13, 10, 17, 62, 60, 28,
        42, 30, 20, 51, 25, 44, 55, 47,
        5, 32, 0, 38, 14, 22, 11, 58,
        18, 53, 63, 9, 61, 27, 29, 50,
        43, 46, 31, 37, 21, 57, 52, 8,
        26, 49, 45, 36, 56, 7, 48, 35,
        6, 34, 33,
    ];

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
        $lower = ($a & self::LSB_MASK) + ($b & self::LSB_MASK);
        $upper = ($a >> 32) + ($b >> 32) + ($lower >> 32);

        return ($upper << 32) | ($lower & self::LSB_MASK);
    }

    /**
     * Subtraction with wrap-around on overflow.
     */
    public static function sub(int $a, int $b): int
    {
        $lower = ($a & self::LSB_MASK) - ($b & self::LSB_MASK);
        $upper = ($a >> 32) - ($b >> 32) + ($lower >> 32);

        return ($upper << 32) | ($lower & self::LSB_MASK);
    }

    /**
     * Multiplication with wrap-around on overflow.
     *
     * @see https://stackoverflow.com/a/31662911
     */
    public static function mul(int $a, int $b): int
    {
        $a_lo = $a << 32 >> 32;
        $a_hi = $a >> 32;
        $b_lo = $b << 32 >> 32;
        $b_hi = $b >> 32;

        $lo_lo = $a_lo * $b_lo;
        $hi_lo = $a_hi * $b_lo;
        $lo_hi = $a_lo * $b_hi;

        // The following expression is the non-branching equivalent of:
        // $carry = $lo_lo >> 32;
        // if ($c1_lo < 0) $carry += $c2_lo;
        // if ($c2_lo < 0) $carry += $c1_lo;
        $carry = ($lo_lo >> 32) + (($a_lo >> self::BITS) & $b_lo) + (($b_lo >> self::BITS) & $a_lo);

        $upper = $carry + $hi_lo + $lo_hi;

        return ($upper << 32) | ($lo_lo & self::LSB_MASK);
    }

    /**
     * Signed division.
     *
     * Provided for completeness.
     */
    public static function div_s(int $a, int $b): int
    {
        return \intdiv($a, $b);
    }

    /**
     * Unsigned division.
     *
     * @see "Hacker's Delight" Chapter 9-3
     */
    public static function div_u(int $a, int $b): int
    {
        if ($b < 0) {
            return self::lt_u($a, $b) ? 0 : 1;
        }

        $q = \intdiv(self::shr_u($a, 1), $b) << 1;
        $r = self::sub($a, self::mul($q, $b));
        if (self::ge_u($r, $b)) {
            $q += 1;
        }

        return $q;
    }

    /**
     * Signed modulo operation.
     *
     * Provided for completeness.
     */
    public static function rem_s(int $a, int $b): int
    {
        return $a % $b;
    }

    /**
     * Unsigned modulo operation.
     *
     * @see "Hacker's Delight" Chapter 9-3
     */
    public static function rem_u(int $a, int $b): int
    {
        if ($b < 0) {
            return self::lt_u($a, $b) ? $a : $a - $b;
        }

        $q = \intdiv(self::shr_u($a, 1), $b) << 1;
        $r = self::sub($a, self::mul($q, $b));
        if (self::ge_u($r, $b)) {
            $r -= $b;
        }

        return $r;
    }

    /**
     * Equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function eq(int $a, int $b): int
    {
        return (int) ($a === $b);
    }

    /**
     * Equals zero comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function eqz(int $a): int
    {
        return (int) ($a === 0);
    }

    /**
     * Not equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function ne(int $a, int $b): int
    {
        return (int) ($a !== $b);
    }

    /**
     * Signed less than comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function lt_s(int $a, int $b): int
    {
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
        return (int) (($a & self::MIN) === ($b & self::MIN) ? $a < $b : $a > $b);
    }

    /**
     * Signed less than or equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function le_s(int $a, int $b): int
    {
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
        return (int) (($a & self::MIN) === ($b & self::MIN) ? $a <= $b : $a >= $b);
    }

    /**
     * Signed greater than comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function gt_s(int $a, int $b): int
    {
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
        return (int) (($a & self::MIN) === ($b & self::MIN) ? $a > $b : $a < $b);
    }

    /**
     * Signed greater than or equal comparison.
     *
     * Returns 1 or 0 to indicate true or false.
     */
    public static function ge_s(int $a, int $b): int
    {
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
        return (int) (($a & self::MIN) === ($b & self::MIN) ? $a >= $b : $a <= $b);
    }

    /**
     * Bitwise AND.
     *
     * Provided for completeness.
     */
    public static function and(int $a, int $b): int
    {
        return $a & $b;
    }

    /**
     * Bitwise OR.
     *
     * Provided for completeness.
     */
    public static function or(int $a, int $b): int
    {
        return $a | $b;
    }

    /**
     * Bitwise XOR.
     *
     * Provided for completeness.
     */
    public static function xor(int $a, int $b): int
    {
        return $a ^ $b;
    }

    /**
     * Shift left.
     *
     * Shift amount truncated to 0 to 64 range.
     */
    public static function shl(int $a, int $b): int
    {
        return $a << ($b & self::MODULO_BITS_MASK);
    }

    /**
     * Signed/arithmetic shift right.
     *
     * Shift amount truncated to 0 to 64 range.
     */
    public static function shr_s(int $a, int $b): int
    {
        return $a >> ($b & self::MODULO_BITS_MASK);
    }

    /**
     * Unsigned/logical shift right.
     *
     * Shift amount truncated to 0 to 64 range.
     */
    public static function shr_u(int $a, int $b): int
    {
        $b &= self::MODULO_BITS_MASK;
        if ($b === 0) {
            return $a;
        }
        return ($a >> $b) & (self::MAX >> ($b - 1));
    }

    /**
     * Bitwise left rotation.
     *
     * Rotation amount truncated to 0 to 64 range.
     */
    public static function rotl(int $a, int $b): int
    {
        return self::shl($a, $b) | self::shr_u($a, self::BITS - ($b & self::MODULO_BITS_MASK));
    }

    /**
     * Bitwise right rotation.
     *
     * Rotation amount truncated to 0 to 64 range.
     */
    public static function rotr(int $a, int $b): int
    {
        return self::shr_u($a, $b) | self::shl($a, self::BITS - ($b & self::MODULO_BITS_MASK));
    }

    /**
     * Count leading zero bits.
     *
     * @see https://www.state-machine.com/fast-deterministic-and-portable-clz
     */
    public static function clz(int $a): int
    {
        if ($a < 0) {
            return 0;
        }

        if ($a >= (1 << 32)) {
            if ($a >= (1 << 48)) {
                if ($a >= (1 << 56)) {
                    $n = 56;
                } else {
                    $n = 48;
                }
            } else {
                if ($a >= (1 << 40)) {
                    $n = 40;
                } else {
                    $n = 32;
                }
            }
        } else {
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
        if ($a === self::MIN) {
            return 63;
        }
        return self::CTZ_LOOKUP[(-$a & $a) % 67];
    }

    /**
     * Population count (count one bits).
     *
     * @todo Test algorithms in "Hacker's Delight" Chapter 5-2.
     */
    public static function popcnt(int $a): int
    {
        return (
            self::POPCNT_LOOKUP[$a & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 8 & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 16 & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 24 & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 32 & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 40 & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 48 & 0xFF]
            + self::POPCNT_LOOKUP[$a >> 56 & 0xFF]
        );
    }

    /**
     * Extend the sign of the least significant 8 bits. The result is in the
     * range of a signed 8-bit integer.
     */
    public static function extend8_s(int $a): int
    {
        return $a << 56 >> 56;
    }

    /**
     * Extend the sign of the least significant 16 bits. The result is in the
     * range of a signed 16-bit integer.
     */
    public static function extend16_s(int $a): int
    {
        return $a << 48 >> 48;
    }

    /**
     * Extend the sign of the least significant 32 bits. The result is in the
     * range of a signed 32-bit integer.
     */
    public static function extend32_s(int $a): int
    {
        return $a << 32 >> 32;
    }
}