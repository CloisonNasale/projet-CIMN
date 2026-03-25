<?php

namespace App\Entity;

use App\Repository\EtatMissionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtatMissionRepository::class)]
class EtatMission
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $idEtatMission = null;

    #[ORM\Column(length: 255)]
    private ?string $libelleEtatMission = null;

    #[ORM\OneToMany(targetEntity: Mission::class, mappedBy: 'etatMission')]
    private Collection $missions;

    public function __construct()
    {
        $this->missions = new ArrayCollection();
    }

    public function getIdEtatMission(): ?int
    {
        return $this->idEtatMission;
    }

    public function getLibelleEtatMission(): ?string
    {
        return $this->libelleEtatMission;
    }

    public function setLibelleEtatMission(string $libelleEtatMission): static
    {
        $this->libelleEtatMission = $libelleEtatMission;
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
            $mission->setEtatMission($this);
        }
        return $this;
    }

    public function removeMission(Mission $mission): static
    {
        if ($this->missions->removeElement($mission)) {
            if ($mission->getEtatMission() === $this) {
                $mission->setEtatMission(null);
            }
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->libelleEtatMission ?? '';
    }
}
