<?php

namespace Tapomix\Doctrine\Behaviors\Contracts;

interface SluggableInterface
{
    public const SLUG_LENGTH = 255;

    public function getSlug(): string;

    public function setSlug(string $slug): static;

    /** Get the raw string to slugify */
    public function getSlugBase(): string;
}
