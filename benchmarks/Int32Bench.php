<?php

declare(strict_types=1);

namespace AdeptDigital\IntUtils\Benchmarks;

use AdeptDigital\IntUtils\Int32;
use PhpBench\Attributes as Bench;

#[Bench\BeforeClassMethods('requireAssertionsDisabled')]
#[Bench\BeforeMethods('init')]
#[Bench\Groups(['int32'])]
final class Int32Bench
{
    use AssertsProductionAssertions;

    private int $a;
    private int $b;

    /**
     * @param array{a: int, b?: int} $params
     */
    public function init(array $params): void
    {
        $this->a = $params['a'];
        $this->b = $params['b'] ?? 0;
    }

    /**
     * @return iterable<string, array{a: int}>
     */
    public function provideUnary(): iterable
    {
        yield 'zero' => ['a' => 0];
        yield 'typical' => ['a' => 0x1234_5678];
        yield 'overflow' => ['a' => Int32::MAX];
        yield 'mixed_sign' => ['a' => -1];
    }

    /**
     * @return iterable<string, array{a: int, b: int}>
     */
    public function provideBinary(): iterable
    {
        yield 'zero' => ['a' => 0, 'b' => 0];
        yield 'typical' => ['a' => 0x1234_5678, 'b' => 0x1111_1111];
        yield 'overflow' => ['a' => Int32::MAX, 'b' => 1];
        yield 'mixed_sign' => ['a' => -1, 'b' => 1];
    }

    /**
     * @return iterable<string, array{a: int, b: int}>
     */
    public function provideDivisor(): iterable
    {
        yield 'zero' => ['a' => 0, 'b' => 1];
        yield 'typical' => ['a' => 0x1234_5678, 'b' => 0x1111_1111];
        yield 'overflow' => ['a' => Int32::MAX, 'b' => 1];
        yield 'mixed_sign' => ['a' => -1, 'b' => 1];
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchAdd(): void
    {
        Int32::add($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchSub(): void
    {
        Int32::sub($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchMul(): void
    {
        Int32::mul($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideDivisor')]
    public function benchDiv_s(): void
    {
        Int32::div_s($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideDivisor')]
    public function benchDiv_u(): void
    {
        Int32::div_u($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideDivisor')]
    public function benchRem_s(): void
    {
        Int32::rem_s($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideDivisor')]
    public function benchRem_u(): void
    {
        Int32::rem_u($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchEq(): void
    {
        Int32::eq($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideUnary')]
    public function benchEqz(): void
    {
        Int32::eqz($this->a);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchNe(): void
    {
        Int32::ne($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchLt_s(): void
    {
        Int32::lt_s($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchLt_u(): void
    {
        Int32::lt_u($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchLe_s(): void
    {
        Int32::le_s($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchLe_u(): void
    {
        Int32::le_u($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchGt_s(): void
    {
        Int32::gt_s($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchGt_u(): void
    {
        Int32::gt_u($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchGe_s(): void
    {
        Int32::ge_s($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchGe_u(): void
    {
        Int32::ge_u($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchAnd(): void
    {
        Int32::and($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchOr(): void
    {
        Int32::or($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchXor(): void
    {
        Int32::xor($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchShl(): void
    {
        Int32::shl($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchShr_s(): void
    {
        Int32::shr_s($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchShr_u(): void
    {
        Int32::shr_u($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchRotl(): void
    {
        Int32::rotl($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideBinary')]
    public function benchRotr(): void
    {
        Int32::rotr($this->a, $this->b);
    }

    #[Bench\ParamProviders('provideUnary')]
    public function benchClz(): void
    {
        Int32::clz($this->a);
    }

    #[Bench\ParamProviders('provideUnary')]
    public function benchCtz(): void
    {
        Int32::ctz($this->a);
    }

    #[Bench\ParamProviders('provideUnary')]
    public function benchPopcnt(): void
    {
        Int32::popcnt($this->a);
    }

    #[Bench\ParamProviders('provideUnary')]
    public function benchExtend8_s(): void
    {
        Int32::extend8_s($this->a);
    }

    #[Bench\ParamProviders('provideUnary')]
    public function benchExtend16_s(): void
    {
        Int32::extend16_s($this->a);
    }
}
