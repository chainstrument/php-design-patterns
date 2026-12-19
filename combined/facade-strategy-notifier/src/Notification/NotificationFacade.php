<?php 

namespace App\Notification;

use App\Notification\Strategy\NotificationStrategyInterface;

class NotificationFacade {
    private NotificationStrategyInterface $strategy;

    public function __construct(NotificationStrategyInterface $strategy) {
        $this->strategy = $strategy;
    }

    public function sendNotification(string $recipient, string $message): void {
        $this->strategy->send($recipient, $message);
    }

    public function setStrategy(NotificationStrategyInterface $strategy): void {
        $this->strategy = $strategy;
    }
}
