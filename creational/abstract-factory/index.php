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

// La même page, rendue par deux familles d'objets différentes :
// le client (Page) ne connaît que l'interface TemplateFactory.
$page = new Page('Le titre', 'Le contenu de la page');

foreach ([new BladeTemplateFactory(), new SmartyTemplateFactory()] as $factory) {
    echo '--- ' . get_class($factory) . " ---\n";
    echo $page->render($factory) . "\n\n";
}
