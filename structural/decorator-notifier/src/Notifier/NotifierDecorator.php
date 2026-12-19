<?php

namespace App\Notifier;

use App\Notifier\NotifierInterface;

abstract class NotifierDecorator implements NotifierInterface
{
    protected NotifierInterface $notifier;

    public function __construct(NotifierInterface $notifier)
    {
        $this->notifier = $notifier;
    }

    abstract public function send(string $message): void;
}
