<?php 

namespace App\Classes\Storage;

use App\Classes\Storage\StorageAPIInterface;

class LocalStorage implements StorageAPIInterface {
    public function read(string $path): string {
        return file_get_contents($path);
    }
    public function write(string $path, string $content): void {
        file_put_contents($path, $content);
    }
    public function delete(string $path): void {
        unlink($path);
    }
}
