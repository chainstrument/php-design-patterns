<?php

// Autoload minimal : charge les classes du dossier class/ (sans namespace)
spl_autoload_register(function (string $class): void {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/class'));
    foreach ($it as $file) {
        if (strcasecmp($file->getBasename('.php'), $class) === 0) {
            require_once $file->getPathname();
            return;
        }
    }
});

$factory = new ShapeFactory();

echo $factory->create('rectangle', new Position(15, 5))->draw() . "\n";
echo $factory->create('circle', new Position(25, 5))->draw() . "\n";

try {
    $factory->create('triangle', new Position(0, 0));
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}
