<?php 

namespace App\Writer;

use App\Writer\LogWriterInterface;

class NullWriter implements LogWriterInterface {
    public function write(string $message): void {}
    public function read(): array { return []; }
    public function clear(): void {}
}


