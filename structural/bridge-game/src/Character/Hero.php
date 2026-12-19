<?php 

namespace App\Character;

class Hero extends GameCharacter {
    public function attack(): void {
        echo "Hero strikes with sword!\n";
    }
}