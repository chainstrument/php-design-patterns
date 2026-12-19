<?php 


namespace App\Character;

use App\Character\GameCharacter;

class Enemy extends GameCharacter {
    public function attack(): void {
        echo "Enemy throws fireball!\n";
    }
}