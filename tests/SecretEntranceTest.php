<?php declare(strict_types=1);

namespace Test;

use App\SecretEntrance;
use PHPUnit\Framework\TestCase;

class SecretEntranceTest extends TestCase
{
    public function testDefaultPasswordIsZero(): void
    {
        $secretEntrance = new SecretEntrance();
        self::assertSame(0, $secretEntrance->password);
    }

    public function testDefaultDialIs50(): void
    {
        $secretEntrance = new SecretEntrance();
        self::assertSame(50, $secretEntrance->dial);
    }

    public function testRotateL3(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->rotateL(3);
        self::assertSame(47, $secretEntrance->dial);
    }

    public function testRotateR5(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->rotateR(5);
        self::assertSame(55, $secretEntrance->dial);
    }

    public function testRotateL50(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->rotateL(50);
        self::assertSame(0, $secretEntrance->dial);
        self::assertSame(1, $secretEntrance->password);
    }

    public function testRotateR50(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->rotateR(50);
        self::assertSame(0, $secretEntrance->dial);
        self::assertSame(1, $secretEntrance->password);
    }

    public function testRotateL55(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->rotateL(55);
        self::assertSame(95, $secretEntrance->dial);
    }

    public function testRotateR55(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->rotateR(55);
        self::assertSame(5, $secretEntrance->dial);
    }

    public function testRotateL350(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->rotateL(350);
        self::assertSame(0, $secretEntrance->dial);
        self::assertSame(1, $secretEntrance->password);
    }

    public function testRotateR350(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->rotateR(350);
        self::assertSame(0, $secretEntrance->dial);
        self::assertSame(1, $secretEntrance->password);
    }

    public function testParseSimpleRotation(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->parseRotation('R8');
        self::assertSame(58, $secretEntrance->dial);
    }

    public function testParseComplexRotation(): void
    {
        $secretEntrance = new SecretEntrance();
        $secretEntrance->parseRotation("R50\nL40\nL60\nR20");
        self::assertSame(20, $secretEntrance->dial);
        self::assertSame(2, $secretEntrance->password);
    }
}
