<?php

namespace App\Notifier;

interface NotifierInterface
{
    public function send(string $message): void;
}
