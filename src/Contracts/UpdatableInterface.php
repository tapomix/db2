<?php

namespace Tapomix\Doctrine\Behaviors\Contracts;

interface UpdatableInterface
{
    public function getUpdatedAt(): ?\DateTimeImmutable;

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static;

    public function forceUpdate(): static;
}
