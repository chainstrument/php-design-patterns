<?php

namespace App\Notifier;

use App\Notifier\NotifierDecorator;

class LoggerDecorator extends NotifierDecorator
{
    public function send(string $message): void
    {
        echo "Logging: $message\n";
        $this->notifier->send($message);
    }
}
