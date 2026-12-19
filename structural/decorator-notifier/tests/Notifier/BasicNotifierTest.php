<?php

namespace Tests\Notifier;

use PHPUnit\Framework\TestCase;
use App\Notifier\BasicNotifier;

class BasicNotifierTest extends TestCase
{
    public function testSendOutputsMessage(): void
    {
        $this->expectOutputString("Sending message: Hello\n");

        $notifier = new BasicNotifier();
        $notifier->send("Hello");
    }
}
