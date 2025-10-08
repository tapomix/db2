<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Sluggable;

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
}
