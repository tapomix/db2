<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Timestampable;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Tapomix\Doctrine\Behaviors\Trait\Updatable\UpdatablePropertiesTrait;

trait TimestampablePropertiesTrait
{
    use UpdatablePropertiesTrait;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    protected \DateTimeImmutable $createdAt;
}
