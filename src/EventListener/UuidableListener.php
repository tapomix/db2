<?php

namespace Tapomix\Doctrine\Behaviors\EventListener;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\Uid\Factory\UuidFactory;
use Tapomix\Doctrine\Behaviors\Contracts\UuidableInterface;

#[AsDoctrineListener(event: Events::prePersist)]
class UuidableListener
{
    public function __construct(
        private readonly UuidFactory $uuidFactory,
    ) {
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof UuidableInterface) {
            $entity->setUuid($this->uuidFactory->create());
        }
    }
}
