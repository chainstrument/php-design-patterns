<?php

require __DIR__ . '/../vendor/autoload.php';

use App\HTMLLogger;
use App\XmlLogger;
use App\Writer\FileWriter;
use App\Writer\NullWriter;

// Abstraction (format du log) et implémentation (destination) varient indépendamment.
$logFile = __DIR__ . '/../logs/app.log';

$htmlLogger = new HTMLLogger(new FileWriter($logFile));
$htmlLogger->log('Message au format HTML, écrit dans un fichier.');

$xmlLogger = new XmlLogger(new NullWriter());
$xmlLogger->log('Message au format XML, ignoré par le NullWriter.');

echo "Contenu de logs/app.log :\n" . file_get_contents($logFile);
