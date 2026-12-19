<?php 

namespace App\Notifier;

class SmsNotifier {
    public function sendSms($phoneNumber, $message) {
        echo "SMS envoyé à $phoneNumber : $message\n";
        // Code réel d’envoi de SMS ici
    }
}