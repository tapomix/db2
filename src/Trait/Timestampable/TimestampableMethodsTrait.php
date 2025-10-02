<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Timestampable;

use Tapomix\Doctrine\Behaviors\Trait\Updatable\UpdatableMethodsTrait;

trait TimestampableMethodsTrait
{
    use UpdatableMethodsTrait;

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $dateTime): static
    {
        $this->createdAt = $dateTime;

        return $this;
    }
}
