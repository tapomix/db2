<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Sluggable;

use Symfony\Component\String\Slugger\AsciiSlugger;

trait SluggableMethodsTrait
{
    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function generateSlug(string $separator = '-'): static
    {
        $slugger = new AsciiSlugger();
        $slug = $slugger->slug($this->getSlugBase(), $separator);

        $this->setSlug(strtolower($slug->toString()));

        return $this;
    }
}
