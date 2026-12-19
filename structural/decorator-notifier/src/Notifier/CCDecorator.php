<?php

namespace App\Notifier;

use App\Notifier\NotifierDecorator;
use App\Notifier\NotifierInterface;

class CCDecorator extends NotifierDecorator
{
    private string $cc;

    public function __construct(NotifierInterface $notifier, string $cc)
    {
        parent::__construct($notifier);
        $this->cc = $cc;
    }

    public function send(string $message): void
    {
        $this->notifier->send($message);
        echo "Sending copy to {$this->cc}\n";
    }
}
