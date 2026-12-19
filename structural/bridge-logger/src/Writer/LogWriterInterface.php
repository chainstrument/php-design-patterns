<?php 

namespace App\Writer;

interface LogWriterInterface {
    public function write(string $message): void;
    public function read(): array; // ou string, selon le besoin
    public function clear(): void;
}
