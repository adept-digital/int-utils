<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Benchmarks;

use AdeptDigital\IntUtils\Int64;
use PhpBench\Attributes as Bench;

#[Bench\BeforeClassMethods('requireAssertionsDisabled')]
#[Bench\BeforeMethods('init')]
#[Bench\ParamProviders('provideOperands')]
#[Bench\Groups(['int64'])]
final class Int64Bench
{
    use AssertsProductionAssertions;

    private int $a;
    private int $b;

    /**
     * @param array{a: int, b: int} $params
     */
    public function init(array $params): void
    {
        $this->a = $params['a'];
        $this->b = $params['b'];
    }

    /**
     * @return iterable<string, array{a: int, b: int}>
     */
    public function provideOperands(): iterable
    {
        yield 'zero' => ['a' => 0, 'b' => 1];
        yield 'typical' => ['a' => 0x1234_5678_9ABC_DEF0, 'b' => 0x1111_1111_1111_1111];
        yield 'overflow' => ['a' => Int64::MAX, 'b' => 1];
        yield 'mixed_sign' => ['a' => -1, 'b' => 1];
    }

    public function benchAdd(): void
    {
        Int64::add($this->a, $this->b);
    }

    public function benchSub(): void
    {
        Int64::sub($this->a, $this->b);
    }

    public function benchMul(): void
    {
        Int64::mul($this->a, $this->b);
    }

    public function benchDiv_s(): void
    {
        Int64::div_s($this->a, $this->b);
    }

    public function benchDiv_u(): void
    {
        Int64::div_u($this->a, $this->b);
    }

    public function benchRem_s(): void
    {
        Int64::rem_s($this->a, $this->b);
    }

    public function benchRem_u(): void
    {
        Int64::rem_u($this->a, $this->b);
    }

    public function benchEq(): void
    {
        Int64::eq($this->a, $this->b);
    }

    public function benchEqz(): void
    {
        Int64::eqz($this->a);
    }

    public function benchNe(): void
    {
        Int64::ne($this->a, $this->b);
    }

    public function benchLt_s(): void
    {
        Int64::lt_s($this->a, $this->b);
    }

    public function benchLt_u(): void
    {
        Int64::lt_u($this->a, $this->b);
    }

    public function benchLe_s(): void
    {
        Int64::le_s($this->a, $this->b);
    }

    public function benchLe_u(): void
    {
        Int64::le_u($this->a, $this->b);
    }

    public function benchGt_s(): void
    {
        Int64::gt_s($this->a, $this->b);
    }

    public function benchGt_u(): void
    {
        Int64::gt_u($this->a, $this->b);
    }

    public function benchGe_s(): void
    {
        Int64::ge_s($this->a, $this->b);
    }

    public function benchGe_u(): void
    {
        Int64::ge_u($this->a, $this->b);
    }

    public function benchAnd(): void
    {
        Int64::and($this->a, $this->b);
    }

    public function benchOr(): void
    {
        Int64::or($this->a, $this->b);
    }

    public function benchXor(): void
    {
        Int64::xor($this->a, $this->b);
    }

    public function benchShl(): void
    {
        Int64::shl($this->a, $this->b);
    }

    public function benchShr_s(): void
    {
        Int64::shr_s($this->a, $this->b);
    }

    public function benchShr_u(): void
    {
        Int64::shr_u($this->a, $this->b);
    }

    public function benchRotl(): void
    {
        Int64::rotl($this->a, $this->b);
    }

    public function benchRotr(): void
    {
        Int64::rotr($this->a, $this->b);
    }

    public function benchClz(): void
    {
        Int64::clz($this->a);
    }

    public function benchCtz(): void
    {
        Int64::ctz($this->a);
    }

    public function benchPopcnt(): void
    {
        Int64::popcnt($this->a);
    }

    public function benchExtend8_s(): void
    {
        Int64::extend8_s($this->a);
    }

    public function benchExtend16_s(): void
    {
        Int64::extend16_s($this->a);
    }

    public function benchExtend32_s(): void
    {
        Int64::extend32_s($this->a);
    }
}
