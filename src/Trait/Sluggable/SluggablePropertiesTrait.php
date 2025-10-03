<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Sluggable;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Tapomix\Doctrine\Behaviors\Contracts\SluggableInterface;

trait SluggablePropertiesTrait
{
    #[ORM\Column(type: Types::STRING, length: SluggableInterface::SLUG_LENGTH, unique: true)]
    protected string $slug;
}
