<?php 

namespace App;

use App\FileSystemItem;

class Directory extends FileSystemItem {
    private $children = [];

    public function add(FileSystemItem $item): void {
        $this->children[] = $item;
    }

    public function display(int $indent = 0): void {
        echo nl2br(str_repeat("  ", $indent) . "+ Dossier : $this->name\n");
        foreach ($this->children as $child) {
            $child->display($indent + 1);
        }
    }
}