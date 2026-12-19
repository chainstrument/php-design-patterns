<?php 

ini_set("display_errors", true);

include_once __DIR__ . '/../vendor/autoload.php';

use App\NotificationFacade;

// Exemple d’utilisation
$notifier = new NotificationFacade();

$notifier->sendNotification('email', 'user@example.com', 'Bonjour via email !');
$notifier->sendNotification('sms', '+33123456789', 'Bonjour via SMS !');
$notifier->sendNotification('push', 'device123', 'Bonjour via notification push !');