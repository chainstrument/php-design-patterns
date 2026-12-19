<?php 

namespace App\Notification\Strategy;

use App\Notification\Strategy\NotificationStrategyInterface;


class PushNotification implements NotificationStrategyInterface {
    public function send(string $recipient, string $message): void {
        echo "Notification push envoyée à $recipient : $message\n";
    }
}