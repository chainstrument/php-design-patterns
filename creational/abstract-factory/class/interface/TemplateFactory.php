<?php

/**
 * Abstract Factory : crée une famille d'objets cohérents
 * (titre, page, moteur de rendu) pour un même moteur de template.
 */
interface TemplateFactory
{
    public function titleTemplate(): TitleTemplate;

    public function pageTemplate(): PageTemplate;

    public function render(): Render;
}
