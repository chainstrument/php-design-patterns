<?php 

namespace App;

use App\FileSystemItem;

class File extends FileSystemItem
{

    public function display(int $indent = 0): void {
        echo nl2br(str_repeat("  ", $indent) . "- Fichier : $this->name\n");
    }
}