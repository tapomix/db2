<?php

namespace Tapomix\Doctrine\Behaviors\EventListener;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Events;
use Tapomix\Doctrine\Behaviors\Contracts\UuidableInterface;
use Tapomix\Doctrine\Behaviors\Contracts\UuidGeneratorInterface;

#[AsDoctrineListener(event: Events::prePersist)]
class UuidableListener
{
    public function __construct(
        private readonly UuidGeneratorInterface $generator,
    ) {
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof UuidableInterface) {
            $entity->setUuid($this->generator->generate());
        }
    }
}
