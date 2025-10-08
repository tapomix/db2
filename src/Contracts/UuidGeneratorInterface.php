<?php

namespace Tapomix\Doctrine\Behaviors\Contracts;

use Symfony\Component\Uid\Uuid;

interface UuidGeneratorInterface
{
    public function generate(): Uuid;
}
