<?php
use PHPUnit\Framework\TestCase;

final class HelloTest extends TestCase
{
    public function testDefaultHello(): void
    {
        require_once __DIR__ . '/../src/hello.php';
        $this->assertSame('Hello, World!', hello());
    }

    public function testHelloWithName(): void
    {
        require_once __DIR__ . '/../src/hello.php';
        $this->assertSame('Hello, Siddharth!', hello('Siddharth'));
    }
}
