<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Tests;

use AdeptDigital\IntUtils\Int32;
use AdeptDigital\IntUtils\Int64;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * These tests were automatically generated from the WebAssembly Specification.
 *
 * @see file://../tools/wast2test
 */
#[CoversClass(Int64::class)]
final class WasmInt64Test extends TestCase
{

    #[Test]
    #[TestWith([1, 1, 2])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, -1, -2])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int64::MAX, 1, Int64::MIN])]
    #[TestWith([Int64::MIN, -1, Int64::MAX])]
    #[TestWith([Int64::MIN, Int64::MIN, 0])]
    #[TestWith([1073741823, 1, 1073741824])]
    public function add(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::add($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([Int64::MAX, -1, Int64::MIN])]
    #[TestWith([Int64::MIN, 1, Int64::MAX])]
    #[TestWith([Int64::MIN, Int64::MIN, 0])]
    #[TestWith([1073741823, -1, 1073741824])]
    public function sub(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::sub($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 1])]
    #[TestWith([1, 0, 0])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1152921504606846976, 4096, 0])]
    #[TestWith([Int64::MIN, 0, 0])]
    #[TestWith([Int64::MIN, -1, Int64::MIN])]
    #[TestWith([Int64::MAX, -1, -9223372036854775807])]
    #[TestWith([81985529216486895, -81985529216486896, 2465395958572223728])]
    #[TestWith([Int64::MAX, Int64::MAX, 1])]
    public function mul(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::mul($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([0, -1, 0])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([Int64::MIN, 2, -4611686018427387904])]
    #[TestWith([-9223372036854775807, 1000, -9223372036854775])]
    #[TestWith([5, 2, 2])]
    #[TestWith([-5, 2, -2])]
    #[TestWith([5, -2, -2])]
    #[TestWith([-5, -2, 2])]
    #[TestWith([7, 3, 2])]
    #[TestWith([-7, 3, -2])]
    #[TestWith([7, -3, -2])]
    #[TestWith([-7, -3, 2])]
    #[TestWith([11, 5, 2])]
    #[TestWith([17, 7, 2])]
    public function div_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::div_s($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([Int64::MIN, -1, 0])]
    #[TestWith([Int64::MIN, 2, 4611686018427387904])]
    #[TestWith([-8074936608141340688, 4294967297, 2414874607])]
    #[TestWith([-9223372036854775807, 1000, 9223372036854775])]
    #[TestWith([5, 2, 2])]
    #[TestWith([-5, 2, 9223372036854775805])]
    #[TestWith([5, -2, 0])]
    #[TestWith([-5, -2, 0])]
    #[TestWith([7, 3, 2])]
    #[TestWith([11, 5, 2])]
    #[TestWith([17, 7, 2])]
    public function div_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::div_u($a, $b));
    }

    #[Test]
    #[TestWith([Int64::MAX, -1, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([0, 1, 0])]
    #[TestWith([0, -1, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([Int64::MIN, -1, 0])]
    #[TestWith([Int64::MIN, 2, 0])]
    #[TestWith([-9223372036854775807, 1000, -807])]
    #[TestWith([5, 2, 1])]
    #[TestWith([-5, 2, -1])]
    #[TestWith([5, -2, 1])]
    #[TestWith([-5, -2, -1])]
    #[TestWith([7, 3, 1])]
    #[TestWith([-7, 3, -1])]
    #[TestWith([7, -3, 1])]
    #[TestWith([-7, -3, -1])]
    #[TestWith([11, 5, 1])]
    #[TestWith([17, 7, 3])]
    public function rem_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::rem_s($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 0])]
    #[TestWith([0, 1, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([Int64::MIN, -1, Int64::MIN])]
    #[TestWith([Int64::MIN, 2, 0])]
    #[TestWith([-8074936608141340688, 4294967297, 2147483649])]
    #[TestWith([-9223372036854775807, 1000, 809])]
    #[TestWith([5, 2, 1])]
    #[TestWith([-5, 2, 1])]
    #[TestWith([5, -2, 5])]
    #[TestWith([-5, -2, -5])]
    #[TestWith([7, 3, 1])]
    #[TestWith([11, 5, 1])]
    #[TestWith([17, 7, 3])]
    public function rem_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::rem_u($a, $b));
    }

    #[Test]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 0])]
    #[TestWith([1, 1, 1])]
    #[TestWith([0, 0, 0])]
    #[TestWith([Int64::MAX, Int64::MIN, 0])]
    #[TestWith([Int64::MAX, -1, Int64::MAX])]
    #[TestWith([4042326015, 4294963440, 4042322160])]
    #[TestWith([-1, -1, -1])]
    public function and(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::and($a, $b));
    }

    #[Test]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([0, 0, 0])]
    #[TestWith([Int64::MAX, Int64::MIN, -1])]
    #[TestWith([Int64::MIN, 0, Int64::MIN])]
    #[TestWith([4042326015, 4294963440, 4294967295])]
    #[TestWith([-1, -1, -1])]
    public function or(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::or($a, $b));
    }

    #[Test]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 1])]
    #[TestWith([1, 1, 0])]
    #[TestWith([0, 0, 0])]
    #[TestWith([Int64::MAX, Int64::MIN, -1])]
    #[TestWith([Int64::MIN, 0, Int64::MIN])]
    #[TestWith([-1, Int64::MIN, Int64::MAX])]
    #[TestWith([-1, Int64::MAX, Int64::MIN])]
    #[TestWith([4042326015, 4294963440, 252645135])]
    #[TestWith([-1, -1, 0])]
    public function xor(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::xor($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 2])]
    #[TestWith([1, 0, 1])]
    #[TestWith([Int64::MAX, 1, -2])]
    #[TestWith([-1, 1, -2])]
    #[TestWith([Int64::MIN, 1, 0])]
    #[TestWith([4611686018427387904, 1, Int64::MIN])]
    #[TestWith([1, 63, Int64::MIN])]
    #[TestWith([1, 64, 1])]
    #[TestWith([1, 65, 2])]
    #[TestWith([1, -1, Int64::MIN])]
    #[TestWith([1, Int64::MAX, Int64::MIN])]
    public function shl(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::shl($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, 1, -1])]
    #[TestWith([Int64::MAX, 1, 4611686018427387903])]
    #[TestWith([Int64::MIN, 1, -4611686018427387904])]
    #[TestWith([4611686018427387904, 1, 2305843009213693952])]
    #[TestWith([1, 64, 1])]
    #[TestWith([1, 65, 0])]
    #[TestWith([1, -1, 0])]
    #[TestWith([1, Int64::MAX, 0])]
    #[TestWith([1, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, 63, -1])]
    #[TestWith([-1, 64, -1])]
    #[TestWith([-1, 65, -1])]
    #[TestWith([-1, -1, -1])]
    #[TestWith([-1, Int64::MAX, -1])]
    #[TestWith([-1, Int64::MIN, -1])]
    public function shr_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::shr_s($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, 1, Int64::MAX])]
    #[TestWith([Int64::MAX, 1, 4611686018427387903])]
    #[TestWith([Int64::MIN, 1, 4611686018427387904])]
    #[TestWith([4611686018427387904, 1, 2305843009213693952])]
    #[TestWith([1, 64, 1])]
    #[TestWith([1, 65, 0])]
    #[TestWith([1, -1, 0])]
    #[TestWith([1, Int64::MAX, 0])]
    #[TestWith([1, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, 63, 1])]
    #[TestWith([-1, 64, -1])]
    #[TestWith([-1, 65, Int64::MAX])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([-1, Int64::MAX, 1])]
    #[TestWith([-1, Int64::MIN, -1])]
    public function shr_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::shr_u($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 2])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, 1, -1])]
    #[TestWith([1, 64, 1])]
    #[TestWith([-6067025490386449714, 1, 6312693092936652189])]
    #[TestWith([-144115184384868352, 4, -2305842950157893617])]
    #[TestWith([-6067173104435169271, 53, 87109505680009935])]
    #[TestWith([-6066028401059725156, 63, 6190357836324913230])]
    #[TestWith([-6067173104435169271, 245, 87109505680009935])]
    #[TestWith([-6067067139002042359, -19, -3530481836149793302])]
    #[TestWith([-6066028401059725156, -9223372036854775745, 6190357836324913230])]
    #[TestWith([1, 63, Int64::MIN])]
    #[TestWith([Int64::MIN, 1, 1])]
    public function rotl(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::rotl($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, Int64::MIN])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, 1, -1])]
    #[TestWith([1, 64, 1])]
    #[TestWith([-6067025490386449714, 1, 6189859291661550951])]
    #[TestWith([-144115184384868352, 4, 1143914305582792704])]
    #[TestWith([-6067173104435169271, 53, 7534987797011123550])]
    #[TestWith([-6066028401059725156, 63, 6314687271590101305])]
    #[TestWith([-6067173104435169271, 245, 7534987797011123550])]
    #[TestWith([-6067067139002042359, -19, -7735078922541506965])]
    #[TestWith([-6066028401059725156, -9223372036854775745, 6314687271590101305])]
    #[TestWith([1, 63, 2])]
    #[TestWith([Int64::MIN, 63, 1])]
    public function rotr(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::rotr($a, $b));
    }

    #[Test]
    #[TestWith([-1, 0])]
    #[TestWith([0, 64])]
    #[TestWith([32768, 48])]
    #[TestWith([255, 56])]
    #[TestWith([Int64::MIN, 0])]
    #[TestWith([1, 63])]
    #[TestWith([2, 62])]
    #[TestWith([Int64::MAX, 1])]
    public function clz(int $a, int $expected): void
    {
        $this->assertSame($expected, Int64::clz($a));
    }

    #[Test]
    #[TestWith([-1, 0])]
    #[TestWith([0, 64])]
    #[TestWith([32768, 15])]
    #[TestWith([65536, 16])]
    #[TestWith([Int64::MIN, 63])]
    #[TestWith([Int64::MAX, 0])]
    public function ctz(int $a, int $expected): void
    {
        $this->assertSame($expected, Int64::ctz($a));
    }

    #[Test]
    #[TestWith([-1, 64])]
    #[TestWith([0, 0])]
    #[TestWith([32768, 1])]
    #[TestWith([-9223231297218904064, 4])]
    #[TestWith([Int64::MAX, 63])]
    #[TestWith([-6148914692668172971, 32])]
    #[TestWith([-7378697629197489494, 32])]
    #[TestWith([-2401053088876216593, 48])]
    public function popcnt(int $a, int $expected): void
    {
        $this->assertSame($expected, Int64::popcnt($a));
    }

    #[Test]
    #[TestWith([0, 0])]
    #[TestWith([127, 127])]
    #[TestWith([128, -128])]
    #[TestWith([255, -1])]
    #[TestWith([81985529216486656, 0])]
    #[TestWith([-81985529216486784, -128])]
    #[TestWith([-1, -1])]
    public function extend8_s(int $a, int $expected): void
    {
        $this->assertSame($expected, Int64::extend8_s($a));
    }

    #[Test]
    #[TestWith([0, 0])]
    #[TestWith([32767, 32767])]
    #[TestWith([32768, -32768])]
    #[TestWith([65535, -1])]
    #[TestWith([1311768467463733248, 0])]
    #[TestWith([-81985529216466944, -32768])]
    #[TestWith([-1, -1])]
    public function extend16_s(int $a, int $expected): void
    {
        $this->assertSame($expected, Int64::extend16_s($a));
    }

    #[Test]
    #[TestWith([0, 0])]
    #[TestWith([32767, 32767])]
    #[TestWith([32768, 32768])]
    #[TestWith([65535, 65535])]
    #[TestWith([Int32::MAX, Int32::MAX])]
    #[TestWith([2147483648, Int32::MIN])]
    #[TestWith([4294967295, -1])]
    #[TestWith([81985526906748928, 0])]
    #[TestWith([-81985529054232576, Int32::MIN])]
    #[TestWith([-1, -1])]
    public function extend32_s(int $a, int $expected): void
    {
        $this->assertSame($expected, Int64::extend32_s($a));
    }

    #[Test]
    #[TestWith([0, 1])]
    #[TestWith([1, 0])]
    #[TestWith([Int64::MIN, 0])]
    #[TestWith([Int64::MAX, 0])]
    #[TestWith([-1, 0])]
    public function eqz(int $a, int $expected): void
    {
        $this->assertSame($expected, Int64::eqz($a));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int64::MIN, Int64::MIN, 1])]
    #[TestWith([Int64::MAX, Int64::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int64::MIN, 0, 0])]
    #[TestWith([0, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, -1, 0])]
    #[TestWith([-1, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, Int64::MAX, 0])]
    #[TestWith([Int64::MAX, Int64::MIN, 0])]
    public function eq(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::eq($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int64::MIN, Int64::MIN, 0])]
    #[TestWith([Int64::MAX, Int64::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int64::MIN, 0, 1])]
    #[TestWith([0, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, -1, 1])]
    #[TestWith([-1, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, Int64::MAX, 1])]
    #[TestWith([Int64::MAX, Int64::MIN, 1])]
    public function ne(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::ne($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int64::MIN, Int64::MIN, 0])]
    #[TestWith([Int64::MAX, Int64::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int64::MIN, 0, 1])]
    #[TestWith([0, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, -1, 1])]
    #[TestWith([-1, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, Int64::MAX, 1])]
    #[TestWith([Int64::MAX, Int64::MIN, 0])]
    public function lt_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::lt_s($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int64::MIN, Int64::MIN, 0])]
    #[TestWith([Int64::MAX, Int64::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int64::MIN, 0, 0])]
    #[TestWith([0, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, -1, 1])]
    #[TestWith([-1, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, Int64::MAX, 0])]
    #[TestWith([Int64::MAX, Int64::MIN, 1])]
    public function lt_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::lt_u($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int64::MIN, Int64::MIN, 1])]
    #[TestWith([Int64::MAX, Int64::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int64::MIN, 0, 1])]
    #[TestWith([0, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, -1, 1])]
    #[TestWith([-1, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, Int64::MAX, 1])]
    #[TestWith([Int64::MAX, Int64::MIN, 0])]
    public function le_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::le_s($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int64::MIN, Int64::MIN, 1])]
    #[TestWith([Int64::MAX, Int64::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int64::MIN, 0, 0])]
    #[TestWith([0, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, -1, 1])]
    #[TestWith([-1, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, Int64::MAX, 0])]
    #[TestWith([Int64::MAX, Int64::MIN, 1])]
    public function le_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::le_u($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int64::MIN, Int64::MIN, 0])]
    #[TestWith([Int64::MAX, Int64::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int64::MIN, 0, 0])]
    #[TestWith([0, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, -1, 0])]
    #[TestWith([-1, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, Int64::MAX, 0])]
    #[TestWith([Int64::MAX, Int64::MIN, 1])]
    public function gt_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::gt_s($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int64::MIN, Int64::MIN, 0])]
    #[TestWith([Int64::MAX, Int64::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int64::MIN, 0, 1])]
    #[TestWith([0, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, -1, 0])]
    #[TestWith([-1, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, Int64::MAX, 1])]
    #[TestWith([Int64::MAX, Int64::MIN, 0])]
    public function gt_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::gt_u($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int64::MIN, Int64::MIN, 1])]
    #[TestWith([Int64::MAX, Int64::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int64::MIN, 0, 0])]
    #[TestWith([0, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, -1, 0])]
    #[TestWith([-1, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, Int64::MAX, 0])]
    #[TestWith([Int64::MAX, Int64::MIN, 1])]
    public function ge_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::ge_s($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int64::MIN, Int64::MIN, 1])]
    #[TestWith([Int64::MAX, Int64::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int64::MIN, 0, 1])]
    #[TestWith([0, Int64::MIN, 0])]
    #[TestWith([Int64::MIN, -1, 0])]
    #[TestWith([-1, Int64::MIN, 1])]
    #[TestWith([Int64::MIN, Int64::MAX, 1])]
    #[TestWith([Int64::MAX, Int64::MIN, 0])]
    public function ge_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int64::ge_u($a, $b));
    }
}