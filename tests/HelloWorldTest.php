<?php declare(strict_types=1);

namespace Test;

use App\HelloWorld;
use PHPUnit\Framework\TestCase;

class HelloWorldTest extends TestCase
{
    public function testHelloWorld(): void
    {
        $helloWorld = new HelloWorld();
        $actual = $helloWorld->hello();

        self::assertEquals('Hello World', $actual);
    }
}
