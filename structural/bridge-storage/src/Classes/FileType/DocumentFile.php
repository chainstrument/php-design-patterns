<?php 


namespace App\Classes\FileType;

use App\Classes\FileType\File;

class DocumentFile extends File {
    public function displayInfo(): void {
        echo "Document file at {$this->path}, preview: " . substr($this->read(), 0, 20) . "...\n";
    }
}