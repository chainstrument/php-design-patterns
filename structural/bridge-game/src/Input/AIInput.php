<?php 

namespace App\Input;

use App\InputDeviceInterface;

class AIInput implements InputDeviceInterface {
    public function getDirection(): string {
        return "toward player";
    }

    public function isAttackPressed(): bool {
        return rand(0, 1) === 1;
    }
}