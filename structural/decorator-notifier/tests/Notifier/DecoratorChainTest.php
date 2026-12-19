<?php

namespace Tests\Notifier;

use PHPUnit\Framework\TestCase;
use App\Notifier\BasicNotifier;
use App\Notifier\LoggerDecorator;
use App\Notifier\EncryptDecorator;
use App\Notifier\CCDecorator;

class DecoratorChainTest extends TestCase
{
    public function testFullChain(): void
    {
        $message = "Hello";
        $encrypted = base64_encode($message);

        $this->expectOutputString(
            "Logging: Hello\n" .
            "Encrypting message...\n" .
            "Sending message: $encrypted\n" .
            "Sending copy to admin@example.com\n"
        );

        $notifier = new LoggerDecorator(
            new EncryptDecorator(
                new CCDecorator(
                    new BasicNotifier(),
                    "admin@example.com"
                )
            )
        );

        $notifier->send($message);
    }
}
