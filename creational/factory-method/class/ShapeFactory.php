<?php

/**
 * Centralise la création des formes : le client demande une forme par son nom
 * et ne manipule que ShapeInterface.
 */
class ShapeFactory
{
    private const SHAPES = [
        'rectangle' => Rectangle::class,
        'circle' => Circle::class,
    ];

    public function create(string $type, Position $position): ShapeInterface
    {
        $class = self::SHAPES[strtolower($type)]
            ?? throw new InvalidArgumentException("Forme inconnue : $type");

        return new $class($position);
    }
}
