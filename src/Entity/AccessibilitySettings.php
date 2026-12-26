<?php

namespace App\Entity;

use App\Repository\AccessibilitySettingsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AccessibilitySettingsRepository::class)]
class AccessibilitySettings
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $owner = null;

    #[ORM\Column]
    private bool $colorBlindMode = false;

    #[ORM\Column]
    private bool $highContrastMode = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isColorBlindMode(): ?bool
    {
        return $this->colorBlindMode;
    }

    public function setColorBlindMode(bool $colorBlindMode): static
    {
        $this->colorBlindMode = $colorBlindMode;

        return $this;
    }

    public function isHighContrastMode(): ?bool
    {
        return $this->highContrastMode;
    }

    public function setHighContrastMode(bool $highContrastMode): static
    {
        $this->highContrastMode = $highContrastMode;

        return $this;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }
}
