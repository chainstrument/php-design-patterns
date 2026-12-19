<?php 


ini_set("display_errors", true);

include_once __DIR__ . '/../vendor/autoload.php';

use App\DocumentServiceProxy;

$service = new DocumentServiceProxy();

echo $service->viewDocument('guest', 101);
// ⛔ Accès refusé au document #101 pour le rôle 'guest'

echo $service->viewDocument('admin', 101);
// Contenu du document #101
