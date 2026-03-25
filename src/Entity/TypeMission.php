<?php

namespace App\Entity;

use App\Repository\TypeMissionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeMissionRepository::class)]
class TypeMission
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $idTypeMission = null;

    #[ORM\Column(length: 255)]
    private ?string $libelleTypeMission = null;

    #[ORM\OneToMany(targetEntity: Mission::class, mappedBy: 'typeMission')]
    private Collection $missions;

    public function __construct()
    {
        $this->missions = new ArrayCollection();
    }

    public function getIdTypeMission(): ?int
    {
        return $this->idTypeMission;
    }

    public function getLibelleTypeMission(): ?string
    {
        return $this->libelleTypeMission;
    }

    public function setLibelleTypeMission(string $libelleTypeMission): static
    {
        $this->libelleTypeMission = $libelleTypeMission;
        return $this;
    }

    public function getMissions(): Collection
    {
        return $this->missions;
    }

    public function addMission(Mission $mission): static
    {
        if (!$this->missions->contains($mission)) {
            $this->missions->add($mission);
            $mission->setTypeMission($this);
        }
        return $this;
    }

    public function removeMission(Mission $mission): static
    {
        if ($this->missions->removeElement($mission)) {
            if ($mission->getTypeMission() === $this) {
                $mission->setTypeMission(null);
            }
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->libelleTypeMission ?? '';
    }
}
