<?php

namespace App\Notifier;

use App\Notifier\NotifierDecorator;

class EncryptDecorator extends NotifierDecorator
{
    public function send(string $message): void
    {
        $encrypted = base64_encode($message);
        echo "Encrypting message...\n";
        $this->notifier->send($encrypted);
    }
}
