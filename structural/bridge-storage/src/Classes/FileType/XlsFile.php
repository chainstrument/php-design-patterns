<?php 

namespace App\Classes\FileType;

use App\Classes\FileType\File;

class XlsFile extends File {
    public function displayInfo(): void {

        $xls = $this->parseXlsx($this->read());

        echo "XLS file at {$this->path}, size: " . strlen($this->read()) . " bytes\n";

    }

    public function parseXlsx(string $data): array {
        // Dummy implementation for example purposes
        return explode("\n", $data);
    }

}