<?php 

include_once __DIR__ . '/../vendor/autoload.php';


use App\ProductServiceCacheProxy;

$service = new ProductServiceCacheProxy();

echo $service->getProduct(1) . "\n";  // Appel réel (lent)
echo $service->getProduct(2) . "\n";  // Appel réel (lent)
echo $service->getProduct(1) . "\n";  // Chargé depuis cache (rapide)
echo $service->getProduct(2) . "\n";  // Chargé depuis cache (rapide)
