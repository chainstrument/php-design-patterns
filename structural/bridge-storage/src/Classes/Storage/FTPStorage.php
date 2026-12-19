<?php 


namespace App\Classes\Storage;

use App\Classes\Storage\StorageAPIInterface;

class FTPStorage implements StorageAPIInterface {
    public function read(string $path): string {
        // Code FTP pour lire un fichier
        return "Contenu depuis FTP: $path";
    }
    public function write(string $path, string $content): void {
        // Code FTP pour écrire un fichier
    }
    public function delete(string $path): void {
        // Code FTP pour supprimer un fichier
    }
}