<?php 

namespace App\Classes\FileType;

use App\Classes\FileType\File;

class XmlFile extends File {
 
    public function displayInfo(): void {
        echo "XML file at {$this->path}, preview: " . substr($this->read(), 0, 20) . "...\n";
    }

    
    public function parseXml(string $data): array {
        $xml = simplexml_load_string($data);
        return json_decode(json_encode($xml), true);
    }
}