<?php 

namespace App\Classes\FileType;

use App\Classes\Storage\StorageAPIInterface;

abstract class File {
    protected StorageAPIInterface $storage;
    protected string $path;

    public function __construct(StorageAPIInterface $storage, string $path) {
        $this->storage = $storage;
        $this->path = $path;
    }

    abstract public function displayInfo(): void;

    public function read(): string {
        return $this->storage->read($this->path);
    }

    public function write(string $content): void {
        $this->storage->write($this->path, $content);
    }

    public function delete(): void {
        $this->storage->delete($this->path);
    }

    public function preview(): string {
        return substr($this->read(), 0, 100) . '...';
    }
}
