<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Notifier\BasicNotifier;
use App\Notifier\LoggerDecorator;
use App\Notifier\EncryptDecorator;
use App\Notifier\CCDecorator;

// Notifier de base
$notifier = new BasicNotifier();

// On ajoute un logger
$notifier = new LoggerDecorator($notifier);

// On chiffre le message
$notifier = new EncryptDecorator($notifier);

// On envoie une copie à quelqu’un
$notifier = new CCDecorator($notifier, 'admin@example.com');

// Et on envoie
$notifier->send("Salut, c'est un message super important !");
