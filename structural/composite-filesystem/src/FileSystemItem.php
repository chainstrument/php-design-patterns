<?php 

namespace App;

abstract class FileSystemItem {
    protected $name;

    public function __construct(string $name) {
        $this->name = $name;
    }

    abstract public function display(int $indent = 0): void;
}