<?php 

namespace App\Notifier;

// Sous-système Notification Push
class PushNotifier {
    public function sendPush($deviceId, $message) {
        echo "Notification push envoyée à $deviceId : $message\n";
        // Code réel d’envoi de notification push ici
    }
}