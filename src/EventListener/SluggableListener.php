<?php

namespace Tapomix\Doctrine\Behaviors\EventListener;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Tapomix\Doctrine\Behaviors\Contracts\SluggableInterface;
use Tapomix\Doctrine\Behaviors\Contracts\SlugGeneratorInterface;

#[AsDoctrineListener(event: Events::prePersist)]
#[AsDoctrineListener(event: Events::preUpdate)]
class SluggableListener
{
    public function __construct(
        private readonly SlugGeneratorInterface $generator,
        private readonly string $separator = '-',
    ) {
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $this->generateSlug($args);
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $this->generateSlug($args);
    }

    /** @param LifecycleEventArgs<EntityManagerInterface> $args */
    private function generateSlug(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof SluggableInterface) {
            $entity->setSlug($this->generator->generate($entity->getSlugBase(), $this->separator));
        }
    }
}
