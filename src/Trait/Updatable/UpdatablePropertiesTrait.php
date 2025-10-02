<?php

namespace Tapomix\Doctrine\Behaviors\Trait\Updatable;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait UpdatablePropertiesTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    protected \DateTimeImmutable $updatedAt;
}
