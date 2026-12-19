<?php 

namespace App;

interface InputDeviceInterface {
    public function getDirection(): string;
    public function isAttackPressed(): bool;
}
