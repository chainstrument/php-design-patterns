<?php 

namespace App\Notification\Strategy;

use App\Notification\Strategy\NotificationStrategyInterface;

class SmsNotification implements NotificationStrategyInterface {
    public function send(string $recipient, string $message): void {
        echo "SMS envoyé à $recipient : $message\n";
    }
}