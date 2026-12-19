<?php 

namespace App\Notification\Strategy;


interface NotificationStrategyInterface {
    public function send(string $recipient, string $message): void;
}
