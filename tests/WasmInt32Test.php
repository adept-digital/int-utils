<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Tests;

use AdeptDigital\IntUtils\Int32;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * These tests were automatically generated from the WebAssembly Specification.
 *
 * @see file://../tools/wast2test
 */
#[CoversClass(Int32::class)]
final class WasmInt32Test extends TestCase
{
    #[Test]
    #[TestWith([1, 1, 2])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, -1, -2])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int32::MAX, 1, Int32::MIN])]
    #[TestWith([Int32::MIN, -1, Int32::MAX])]
    #[TestWith([Int32::MIN, Int32::MIN, 0])]
    #[TestWith([1073741823, 1, 1073741824])]
    public function add(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::add($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([Int32::MAX, -1, Int32::MIN])]
    #[TestWith([Int32::MIN, 1, Int32::MAX])]
    #[TestWith([Int32::MIN, Int32::MIN, 0])]
    #[TestWith([1073741823, -1, 1073741824])]
    public function sub(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::sub($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 1])]
    #[TestWith([1, 0, 0])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([268435456, 4096, 0])]
    #[TestWith([Int32::MIN, 0, 0])]
    #[TestWith([Int32::MIN, -1, Int32::MIN])]
    #[TestWith([Int32::MAX, -1, -2147483647])]
    #[TestWith([19088743, 1985229328, 898528368])]
    #[TestWith([Int32::MAX, Int32::MAX, 1])]
    public function mul(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::mul($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([0, -1, 0])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([Int32::MIN, 2, -1073741824])]
    #[TestWith([-2147483647, 1000, -2147483])]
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
        $this->assertSame($expected, Int32::div_s($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([Int32::MIN, -1, 0])]
    #[TestWith([Int32::MIN, 2, 1073741824])]
    #[TestWith([-1880092688, 65537, 36847])]
    #[TestWith([-2147483647, 1000, 2147483])]
    #[TestWith([5, 2, 2])]
    #[TestWith([-5, 2, 2147483645])]
    #[TestWith([5, -2, 0])]
    #[TestWith([-5, -2, 0])]
    #[TestWith([7, 3, 2])]
    #[TestWith([11, 5, 2])]
    #[TestWith([17, 7, 2])]
    public function div_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::div_u($a, $b));
    }

    #[Test]
    #[TestWith([Int32::MAX, -1, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([0, 1, 0])]
    #[TestWith([0, -1, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([Int32::MIN, -1, 0])]
    #[TestWith([Int32::MIN, 2, 0])]
    #[TestWith([-2147483647, 1000, -647])]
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
        $this->assertSame($expected, Int32::rem_s($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 0])]
    #[TestWith([0, 1, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([Int32::MIN, -1, Int32::MIN])]
    #[TestWith([Int32::MIN, 2, 0])]
    #[TestWith([-1880092688, 65537, 32769])]
    #[TestWith([-2147483647, 1000, 649])]
    #[TestWith([5, 2, 1])]
    #[TestWith([-5, 2, 1])]
    #[TestWith([5, -2, 5])]
    #[TestWith([-5, -2, -5])]
    #[TestWith([7, 3, 1])]
    #[TestWith([11, 5, 1])]
    #[TestWith([17, 7, 3])]
    public function rem_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::rem_u($a, $b));
    }

    #[Test]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 0])]
    #[TestWith([1, 1, 1])]
    #[TestWith([0, 0, 0])]
    #[TestWith([Int32::MAX, Int32::MIN, 0])]
    #[TestWith([Int32::MAX, -1, Int32::MAX])]
    #[TestWith([-252641281, -3856, -252645136])]
    #[TestWith([-1, -1, -1])]
    public function and(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::and($a, $b));
    }

    #[Test]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([0, 0, 0])]
    #[TestWith([Int32::MAX, Int32::MIN, -1])]
    #[TestWith([Int32::MIN, 0, Int32::MIN])]
    #[TestWith([-252641281, -3856, -1])]
    #[TestWith([-1, -1, -1])]
    public function or(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::or($a, $b));
    }

    #[Test]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 1])]
    #[TestWith([1, 1, 0])]
    #[TestWith([0, 0, 0])]
    #[TestWith([Int32::MAX, Int32::MIN, -1])]
    #[TestWith([Int32::MIN, 0, Int32::MIN])]
    #[TestWith([-1, Int32::MIN, Int32::MAX])]
    #[TestWith([-1, Int32::MAX, Int32::MIN])]
    #[TestWith([-252641281, -3856, 252645135])]
    #[TestWith([-1, -1, 0])]
    public function xor(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::xor($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 2])]
    #[TestWith([1, 0, 1])]
    #[TestWith([Int32::MAX, 1, -2])]
    #[TestWith([-1, 1, -2])]
    #[TestWith([Int32::MIN, 1, 0])]
    #[TestWith([1073741824, 1, Int32::MIN])]
    #[TestWith([1, 31, Int32::MIN])]
    #[TestWith([1, 32, 1])]
    #[TestWith([1, 33, 2])]
    #[TestWith([1, -1, Int32::MIN])]
    #[TestWith([1, Int32::MAX, Int32::MIN])]
    public function shl(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::shl($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, 1, -1])]
    #[TestWith([Int32::MAX, 1, 1073741823])]
    #[TestWith([Int32::MIN, 1, -1073741824])]
    #[TestWith([1073741824, 1, 536870912])]
    #[TestWith([1, 32, 1])]
    #[TestWith([1, 33, 0])]
    #[TestWith([1, -1, 0])]
    #[TestWith([1, Int32::MAX, 0])]
    #[TestWith([1, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, 31, -1])]
    #[TestWith([-1, 32, -1])]
    #[TestWith([-1, 33, -1])]
    #[TestWith([-1, -1, -1])]
    #[TestWith([-1, Int32::MAX, -1])]
    #[TestWith([-1, Int32::MIN, -1])]
    public function shr_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::shr_s($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, 1, Int32::MAX])]
    #[TestWith([Int32::MAX, 1, 1073741823])]
    #[TestWith([Int32::MIN, 1, 1073741824])]
    #[TestWith([1073741824, 1, 536870912])]
    #[TestWith([1, 32, 1])]
    #[TestWith([1, 33, 0])]
    #[TestWith([1, -1, 0])]
    #[TestWith([1, Int32::MAX, 0])]
    #[TestWith([1, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, 31, 1])]
    #[TestWith([-1, 32, -1])]
    #[TestWith([-1, 33, Int32::MAX])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([-1, Int32::MAX, 1])]
    #[TestWith([-1, Int32::MIN, -1])]
    public function shr_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::shr_u($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, 2])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, 1, -1])]
    #[TestWith([1, 32, 1])]
    #[TestWith([-1412589450, 1, 1469788397])]
    #[TestWith([-33498112, 4, -535969777])]
    #[TestWith([-1329474845, 5, 406477942])]
    #[TestWith([32768, 37, 1048576])]
    #[TestWith([-1329474845, 65285, 406477942])]
    #[TestWith([1989852383, -19, 1469837011])]
    #[TestWith([1989852383, -2147483635, 1469837011])]
    #[TestWith([1, 31, Int32::MIN])]
    #[TestWith([Int32::MIN, 1, 1])]
    public function rotl(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::rotl($a, $b));
    }

    #[Test]
    #[TestWith([1, 1, Int32::MIN])]
    #[TestWith([1, 0, 1])]
    #[TestWith([-1, 1, -1])]
    #[TestWith([1, 32, 1])]
    #[TestWith([-16724992, 1, 2139121152])]
    #[TestWith([524288, 4, 32768])]
    #[TestWith([-1329474845, 5, 495324823])]
    #[TestWith([32768, 37, 1024])]
    #[TestWith([-1329474845, 65285, 495324823])]
    #[TestWith([1989852383, -19, -419711787])]
    #[TestWith([1989852383, -2147483635, -419711787])]
    #[TestWith([1, 31, 2])]
    #[TestWith([Int32::MIN, 31, 1])]
    public function rotr(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::rotr($a, $b));
    }

    #[Test]
    #[TestWith([-1, 0])]
    #[TestWith([0, 32])]
    #[TestWith([32768, 16])]
    #[TestWith([255, 24])]
    #[TestWith([Int32::MIN, 0])]
    #[TestWith([1, 31])]
    #[TestWith([2, 30])]
    #[TestWith([Int32::MAX, 1])]
    public function clz(int $a, int $expected): void
    {
        $this->assertSame($expected, Int32::clz($a));
    }

    #[Test]
    #[TestWith([-1, 0])]
    #[TestWith([0, 32])]
    #[TestWith([32768, 15])]
    #[TestWith([65536, 16])]
    #[TestWith([Int32::MIN, 31])]
    #[TestWith([Int32::MAX, 0])]
    public function ctz(int $a, int $expected): void
    {
        $this->assertSame($expected, Int32::ctz($a));
    }

    #[Test]
    #[TestWith([-1, 32])]
    #[TestWith([0, 0])]
    #[TestWith([32768, 1])]
    #[TestWith([-2147450880, 2])]
    #[TestWith([Int32::MAX, 31])]
    #[TestWith([-1431655766, 16])]
    #[TestWith([1431655765, 16])]
    #[TestWith([-559038737, 24])]
    public function popcnt(int $a, int $expected): void
    {
        $this->assertSame($expected, Int32::popcnt($a));
    }

    #[Test]
    #[TestWith([0, 0])]
    #[TestWith([127, 127])]
    #[TestWith([128, -128])]
    #[TestWith([255, -1])]
    #[TestWith([19088640, 0])]
    #[TestWith([-19088768, -128])]
    #[TestWith([-1, -1])]
    public function extend8_s(int $a, int $expected): void
    {
        $this->assertSame($expected, Int32::extend8_s($a));
    }

    #[Test]
    #[TestWith([0, 0])]
    #[TestWith([32767, 32767])]
    #[TestWith([32768, -32768])]
    #[TestWith([65535, -1])]
    #[TestWith([19070976, 0])]
    #[TestWith([-19103744, -32768])]
    #[TestWith([-1, -1])]
    public function extend16_s(int $a, int $expected): void
    {
        $this->assertSame($expected, Int32::extend16_s($a));
    }

    #[Test]
    #[TestWith([0, 1])]
    #[TestWith([1, 0])]
    #[TestWith([Int32::MIN, 0])]
    #[TestWith([Int32::MAX, 0])]
    #[TestWith([-1, 0])]
    public function eqz(int $a, int $expected): void
    {
        $this->assertSame($expected, Int32::eqz($a));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int32::MIN, Int32::MIN, 1])]
    #[TestWith([Int32::MAX, Int32::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int32::MIN, 0, 0])]
    #[TestWith([0, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, -1, 0])]
    #[TestWith([-1, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, Int32::MAX, 0])]
    #[TestWith([Int32::MAX, Int32::MIN, 0])]
    public function eq(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::eq($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int32::MIN, Int32::MIN, 0])]
    #[TestWith([Int32::MAX, Int32::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int32::MIN, 0, 1])]
    #[TestWith([0, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, -1, 1])]
    #[TestWith([-1, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, Int32::MAX, 1])]
    #[TestWith([Int32::MAX, Int32::MIN, 1])]
    public function ne(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::ne($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int32::MIN, Int32::MIN, 0])]
    #[TestWith([Int32::MAX, Int32::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int32::MIN, 0, 1])]
    #[TestWith([0, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, -1, 1])]
    #[TestWith([-1, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, Int32::MAX, 1])]
    #[TestWith([Int32::MAX, Int32::MIN, 0])]
    public function lt_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::lt_s($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int32::MIN, Int32::MIN, 0])]
    #[TestWith([Int32::MAX, Int32::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int32::MIN, 0, 0])]
    #[TestWith([0, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, -1, 1])]
    #[TestWith([-1, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, Int32::MAX, 0])]
    #[TestWith([Int32::MAX, Int32::MIN, 1])]
    public function lt_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::lt_u($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int32::MIN, Int32::MIN, 1])]
    #[TestWith([Int32::MAX, Int32::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int32::MIN, 0, 1])]
    #[TestWith([0, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, -1, 1])]
    #[TestWith([-1, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, Int32::MAX, 1])]
    #[TestWith([Int32::MAX, Int32::MIN, 0])]
    public function le_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::le_s($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int32::MIN, Int32::MIN, 1])]
    #[TestWith([Int32::MAX, Int32::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 0])]
    #[TestWith([0, 1, 1])]
    #[TestWith([Int32::MIN, 0, 0])]
    #[TestWith([0, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, -1, 1])]
    #[TestWith([-1, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, Int32::MAX, 0])]
    #[TestWith([Int32::MAX, Int32::MIN, 1])]
    public function le_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::le_u($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int32::MIN, Int32::MIN, 0])]
    #[TestWith([Int32::MAX, Int32::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int32::MIN, 0, 0])]
    #[TestWith([0, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, -1, 0])]
    #[TestWith([-1, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, Int32::MAX, 0])]
    #[TestWith([Int32::MAX, Int32::MIN, 1])]
    public function gt_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::gt_s($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 0])]
    #[TestWith([1, 1, 0])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int32::MIN, Int32::MIN, 0])]
    #[TestWith([Int32::MAX, Int32::MAX, 0])]
    #[TestWith([-1, -1, 0])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int32::MIN, 0, 1])]
    #[TestWith([0, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, -1, 0])]
    #[TestWith([-1, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, Int32::MAX, 1])]
    #[TestWith([Int32::MAX, Int32::MIN, 0])]
    public function gt_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::gt_u($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 0])]
    #[TestWith([Int32::MIN, Int32::MIN, 1])]
    #[TestWith([Int32::MAX, Int32::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int32::MIN, 0, 0])]
    #[TestWith([0, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, -1, 0])]
    #[TestWith([-1, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, Int32::MAX, 0])]
    #[TestWith([Int32::MAX, Int32::MIN, 1])]
    public function ge_s(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::ge_s($a, $b));
    }

    #[Test]
    #[TestWith([0, 0, 1])]
    #[TestWith([1, 1, 1])]
    #[TestWith([-1, 1, 1])]
    #[TestWith([Int32::MIN, Int32::MIN, 1])]
    #[TestWith([Int32::MAX, Int32::MAX, 1])]
    #[TestWith([-1, -1, 1])]
    #[TestWith([1, 0, 1])]
    #[TestWith([0, 1, 0])]
    #[TestWith([Int32::MIN, 0, 1])]
    #[TestWith([0, Int32::MIN, 0])]
    #[TestWith([Int32::MIN, -1, 0])]
    #[TestWith([-1, Int32::MIN, 1])]
    #[TestWith([Int32::MIN, Int32::MAX, 1])]
    #[TestWith([Int32::MAX, Int32::MIN, 0])]
    public function ge_u(int $a, int $b, int $expected): void
    {
        $this->assertSame($expected, Int32::ge_u($a, $b));
    }
}