<?php 

namespace App\Classes\Storage;

use App\Classes\Storage\StorageAPIInterface;

class CompressedStorage implements StorageAPIInterface {
    private StorageAPIInterface $baseStorage;

    public function __construct(StorageAPIInterface $storage) {
        $this->baseStorage = $storage;
    }

    public function read(string $path): string {
        $compressed = $this->baseStorage->read($path);
        return gzuncompress($compressed);
    }

    public function write(string $path, string $content): void {
        $compressed = gzcompress($content);
        $this->baseStorage->write($path, $compressed);
    }

    public function delete(string $path): void {
        $this->baseStorage->delete($path);
    }
}
