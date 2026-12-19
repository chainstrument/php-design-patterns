<?php

/** Rendu simulé façon Smarty : remplace {$variable}. */
class SmartyRender implements Render
{
    public function render(string $templateString, array $arguments = []): string
    {
        return preg_replace_callback(
            '/\{\$(\w+)\}/',
            fn (array $m) => htmlspecialchars((string) ($arguments[$m[1]] ?? '')),
            $templateString
        );
    }
}
