<?php

namespace Tapomix\Doctrine\Behaviors\Contracts;

interface SlugGeneratorInterface
{
    public function generate(string $raw, string $separator = '-'): string;
}
