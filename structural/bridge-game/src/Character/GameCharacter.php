<?php 

namespace App\Character;

use App\InputDeviceInterface;

abstract class GameCharacter {
    protected InputDeviceInterface $input;

    public function __construct(InputDeviceInterface $input) {
        $this->input = $input;
    }

    public function update(): void {
        echo "Moving: " . $this->input->getDirection() . "\n";
        if ($this->input->isAttackPressed()) {
            $this->attack();
        }
    }

    abstract public function attack(): void;
}
