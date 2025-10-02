<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Updatable;

trait UpdatableMethodsTrait
{
    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $dateTime): static
    {
        $this->updatedAt = $dateTime;

        return $this;
    }

    /** Update a "doctrine" field to force the trigger of the update event on the entity. */
    public function forceUpdate(): static
    {
        return $this->setUpdatedAt(new \DateTimeImmutable());
    }
}
