<?php 

namespace App\Classes\Storage;

interface StorageAPIInterface {
    public function read(string $path): string;
    public function write(string $path, string $content): void;
    public function delete(string $path): void;
}
