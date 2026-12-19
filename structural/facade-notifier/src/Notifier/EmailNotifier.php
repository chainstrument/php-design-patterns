<?php 

namespace App\Notifier;

class EmailNotifier {
    public function sendEmail($recipient, $message) {
        echo "Email envoyé à $recipient : $message\n";
        // Code réel d’envoi d’email ici
    }
}