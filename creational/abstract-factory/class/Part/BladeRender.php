<?php

/** Rendu simulé façon Blade : remplace {{ $variable }}. */
class BladeRender implements Render
{
    public function render(string $templateString, array $arguments = []): string
    {
        return preg_replace_callback(
            '/\{\{\s*\$(\w+)\s*\}\}/',
            fn (array $m) => htmlspecialchars((string) ($arguments[$m[1]] ?? '')),
            $templateString
        );
    }
}
