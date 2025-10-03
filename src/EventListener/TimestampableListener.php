<?php

namespace Tapomix\Doctrine\Behaviors\EventListener;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Events;
use Tapomix\Doctrine\Behaviors\Contracts\TimestampableInterface;

#[AsDoctrineListener(event: Events::prePersist, priority: 110)] // higher than UpdatableListener to handle createdAt before updatedAt
class TimestampableListener extends UpdatableListener
{
    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof TimestampableInterface) {
            $entity->setCreatedAt(new \DateTimeImmutable());
            // updatedAt is handled in UpdatableListener
        }
    }
}
