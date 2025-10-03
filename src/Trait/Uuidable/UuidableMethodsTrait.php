<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Uuidable;

use Symfony\Component\Uid\Uuid;

trait UuidableMethodsTrait
{
    public function getUuid(): Uuid
    {
        return $this->uuid;
    }

    public function setUuid(Uuid $uuid): static
    {
        $this->uuid = $uuid;

        return $this;
    }
}
