<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Uuidable;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

trait UuidablePropertiesTrait
{
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    protected Uuid $uuid;
}
