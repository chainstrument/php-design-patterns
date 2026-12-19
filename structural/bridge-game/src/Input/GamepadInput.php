<?php 

namespace App\Input;

use App\InputDeviceInterface;

class GamepadInput implements InputDeviceInterface {
    public function getDirection(): string {
        return "right";
    }

    public function isAttackPressed(): bool {
        return false;
    }
}
