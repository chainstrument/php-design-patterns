<?php 

namespace App\Input;

use App\InputDeviceInterface;

class KeyboardInput implements InputDeviceInterface {
    public function getDirection(): string {
        // Imaginons qu'on lit W, A, S, D
        return "left";
    }

    public function isAttackPressed(): bool {
        return true; // Simulation
    }
}