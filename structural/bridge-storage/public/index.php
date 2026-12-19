<?php 


include __DIR__ . '/../vendor/autoload.php';

use App\Classes\Storage\LocalStorage;
use App\Classes\Storage\FTPStorage;
use App\Classes\FileType\ImageFile;
use App\Classes\FileType\DocumentFile;

$localStorage = new LocalStorage();
$ftpStorage = new FTPStorage();

$imageLocal = new ImageFile($localStorage, "/images/photo.jpg");
$imageFTP = new ImageFile($ftpStorage, "/images/photo.jpg");

$docLocal = new DocumentFile($localStorage, __DIR__ . '/docs/manual.txt');

$docLocal->write("Ceci est le contenu du document docs manual.");

echo $docLocal->read() . "\n";

// $imageLocal->displayInfo();
// $imageFTP->displayInfo();
// $docLocal->displayInfo();
