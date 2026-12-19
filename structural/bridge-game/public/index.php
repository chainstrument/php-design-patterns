<?php 

require_once __DIR__ . '/../vendor/autoload.php';

use App\Character\Hero;
use App\Character\Enemy;
use App\Input\KeyboardInput;
use App\Input\GamepadInput;
use App\Input\AIInput;

$keyboard = new KeyboardInput();
$gamepad = new GamepadInput();
$ai = new AIInput();

$hero = new Hero($keyboard);
$enemy = new Enemy($ai);

echo "--- HERO ---\n";
$hero->update();

echo "--- ENEMY ---\n";
$enemy->update();
