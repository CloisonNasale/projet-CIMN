<?php

namespace App\Entity;

use App\Repository\MissionRepository;
use App\Validator\DateRange;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MissionRepository::class)]
#[DateRange]
class Mission
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $idMission = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $budget = null;

    #[ORM\ManyToOne(inversedBy: 'missions')]
    #[ORM\JoinColumn(name: 'id_client', referencedColumnName: 'id_client')]
    private ?Client $client = null;

    #[ORM\ManyToOne(inversedBy: 'missions')]
    #[ORM\JoinColumn(name: 'id_type_mission', referencedColumnName: 'id_type_mission')]
    private ?TypeMission $typeMission = null;

    #[ORM\ManyToOne(inversedBy: 'missions')]
    #[ORM\JoinColumn(name: 'id_etat_mission', referencedColumnName: 'id_etat_mission')]
    private ?EtatMission $etatMission = null;

    #[ORM\ManyToOne(inversedBy: 'missions')]
    #[ORM\JoinColumn(name: 'id_salarie', referencedColumnName: 'id_salarie')]
    private ?Salarie $responsable = null;

    public function getIdMission(): ?int
    {
        return $this->idMission;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeInterface $dateDebut): static
    {
        $this->dateDebut = $dateDebut;
        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeInterface $dateFin): static
    {
        $this->dateFin = $dateFin;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getBudget(): ?string
    {
        return $this->budget;
    }

    public function setBudget(string $budget): static
    {
        $this->budget = $budget;
        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;
        return $this;
    }

    public function getTypeMission(): ?TypeMission
    {
        return $this->typeMission;
    }

    public function setTypeMission(?TypeMission $typeMission): static
    {
        $this->typeMission = $typeMission;
        return $this;
    }

    public function getEtatMission(): ?EtatMission
    {
        return $this->etatMission;
    }

    public function setEtatMission(?EtatMission $etatMission): static
    {
        $this->etatMission = $etatMission;
        return $this;
    }

    public function getResponsable(): ?Salarie
    {
        return $this->responsable;
    }

    public function setResponsable(?Salarie $responsable): static
    {
        $this->responsable = $responsable;
        return $this;
    }
}
