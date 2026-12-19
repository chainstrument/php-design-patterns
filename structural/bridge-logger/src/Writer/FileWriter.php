<?php 

namespace App\Writer;

use App\Writer\LogWriterInterface;

class FileWriter implements LogWriterInterface {
    private string $file;

    public function __construct(string $file) {
        $this->file = $file;
    }

    public function write(string $message): void {
        file_put_contents($this->file, $message . PHP_EOL, FILE_APPEND);
    }

    public function read(): array {
        if (!file_exists($this->file)) return [];
        return file($this->file, FILE_IGNORE_NEW_LINES);
    }

    public function clear(): void {
        if (file_exists($this->file)) {
            file_put_contents($this->file, '');
        }
    }
}
