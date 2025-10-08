<?php

namespace Tapomix\Doctrine\Behaviors\Service;

use Symfony\Component\String\Slugger\AsciiSlugger;
use Tapomix\Doctrine\Behaviors\Contracts\SlugGeneratorInterface;

class SlugGenerator implements SlugGeneratorInterface
{
    public function generate(string $raw, string $separator = '-'): string
    {
        $slugger = new AsciiSlugger();
        $slug = $slugger->slug($raw, $separator);

        return strtolower($slug->toString());
    }
}
