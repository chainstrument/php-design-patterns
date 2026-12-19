<?php 

ini_set('display_errors', true);
include __DIR__ . '/../vendor/autoload.php';

use App\Notification\NotificationFacade;
use App\Notification\Strategy\EmailNotification;
use App\Notification\Strategy\SmsNotification;
use App\Notification\Strategy\PushNotification;

// Création de la façade avec une stratégie email par défaut
$facade = new NotificationFacade(new EmailNotification());
$facade->sendNotification('user@example.com', 'Bonjour via email !');

// Changement dynamique de stratégie pour SMS
$facade->setStrategy(new SmsNotification());
$facade->sendNotification('+33123456789', 'Bonjour via SMS !');

// Changement dynamique de stratégie pour Push
$facade->setStrategy(new PushNotification());
$facade->sendNotification('device123', 'Bonjour via notification push !');
