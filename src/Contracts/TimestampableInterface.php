<?php

namespace Tapomix\Doctrine\Behaviors\Contracts;

interface TimestampableInterface extends UpdatableInterface
{
    public function getCreatedAt(): ?\DateTimeImmutable;

    public function setCreatedAt(\DateTimeImmutable $createdAt): static;
}
