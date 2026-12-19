<?php

class Circle implements ShapeInterface
{
    public function __construct(private Position $position)
    {
    }

    public function draw(): string
    {
        return sprintf('Circle dessiné en x: %d, y: %d', $this->position->getX(), $this->position->getY());
    }
}
