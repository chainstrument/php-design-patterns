<?php 


include __DIR__ . '/../vendor/autoload.php';

use App\Classes\LocalStorage;
use App\Classes\CompressedStorage; 
use App\Classes\DocumentFile;

$compressedLocal = new CompressedStorage(new LocalStorage());

$file = new DocumentFile($compressedLocal, __DIR__ . '/docs/manual.txt');
$file->write("Ceci est le contenu compressé du document.");

echo $file->preview() . "\n";
