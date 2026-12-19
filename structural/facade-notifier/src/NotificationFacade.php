<?php 

namespace App;

use App\Notifier\EmailNotifier;
use App\Notifier\SmsNotifier;
use App\Notifier\PushNotifier;

class NotificationFacade {

    private $emailNotifier;
    private $smsNotifier;
    private $pushNotifier;

    public function __construct() {
        $this->emailNotifier = new EmailNotifier();
        $this->smsNotifier = new SmsNotifier();
        $this->pushNotifier = new PushNotifier();
    }

    // Envoie une notification selon le canal choisi
    public function sendNotification($channel, $recipient, $message) {
        switch (strtolower($channel)) {
            case 'email':
                $this->emailNotifier->sendEmail($recipient, $message);
                break;
            case 'sms':
                $this->smsNotifier->sendSms($recipient, $message);
                break;
            case 'push':
                $this->pushNotifier->sendPush($recipient, $message);
                break;
            default:
                echo "Canal de notification inconnu.\n";
        }
    }
}