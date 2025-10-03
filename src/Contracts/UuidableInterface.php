<?php

namespace Tapomix\Doctrine\Behaviors\Contracts;

use Symfony\Component\Uid\Uuid;

interface UuidableInterface
{
    public function getUuid(): Uuid;

    public function setUuid(Uuid $uuid): static;
}
