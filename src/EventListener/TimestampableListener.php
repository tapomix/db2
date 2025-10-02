<?php

namespace Tapomix\Doctrine\Behaviors\EventListener;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Events;
use Tapomix\Doctrine\Behaviors\Contracts\TimestampableInterface;

#[AsDoctrineListener(event: Events::prePersist)]
class TimestampableListener extends UpdatableListener
{
    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof TimestampableInterface) {
            $now = new \DateTimeImmutable();
            $entity
                ->setCreatedAt($now)
                ->setUpdatedAt($now)
            ;
        }
    }
}
