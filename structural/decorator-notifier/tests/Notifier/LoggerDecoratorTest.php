<?php

namespace Tests\Notifier;

use PHPUnit\Framework\TestCase;
use App\Notifier\BasicNotifier;
use App\Notifier\LoggerDecorator;

class LoggerDecoratorTest extends TestCase
{
    public function testLoggerAddsLogBeforeSending(): void
    {
        $this->expectOutputString("Logging: Hello\nSending message: Hello\n");

        $notifier = new LoggerDecorator(new BasicNotifier());
        $notifier->send("Hello");
    }
}
