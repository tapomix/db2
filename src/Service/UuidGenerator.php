<?php

namespace Tapomix\Doctrine\Behaviors\Service;

use Symfony\Component\Uid\Factory\UuidFactory;
use Symfony\Component\Uid\Uuid;
use Tapomix\Doctrine\Behaviors\Contracts\UuidGeneratorInterface;

class UuidGenerator implements UuidGeneratorInterface
{
    public function __construct(
        private readonly UuidFactory $factory,
    ) {
    }

    public function generate(): Uuid
    {
        return $this->factory->create();
    }
}
