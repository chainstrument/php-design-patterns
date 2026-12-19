<?php 

include __DIR__ . '/../vendor/autoload.php';

use App\Directory;
use App\File;


// 4. Exemple d’utilisation
$root = new Directory("racine");

$documents = new Directory("documents");
$documents->add(new File("cv.pdf"));
$documents->add(new File("lettre_motivation.docx"));

$images = new Directory("images");
$images->add(new File("vacances.jpg"));
$images->add(new File("profil.png"));

$root->add($documents);
$root->add($images);
$root->add(new File("todo.txt"));

$root->display();