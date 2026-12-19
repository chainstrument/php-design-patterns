<?php 


namespace App\Classes\FileType;

use App\Classes\FileType\File;

class ImageFile extends File {
    public function displayInfo(): void {
        echo "Image file at {$this->path}, size: " . strlen($this->read()) . " bytes\n";
    }


}