<?php

namespace App\Notifier;

use App\Notifier\NotifierInterface;

class BasicNotifier implements NotifierInterface
{
    public function send(string $message): void
    {
        echo "Sending message: $message\n";
    }
}
