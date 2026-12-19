<?php 

namespace App\Notification\Strategy;

use App\Notification\Strategy\NotificationStrategyInterface;

class EmailNotification implements NotificationStrategyInterface {
    public function send(string $recipient, string $message): void {
        echo "Email envoyé à $recipient : $message\n";
    }
}
