<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'maintenance')]
class Maintenance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    private int $mileage = 0;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\PositiveOrZero]
    private string $cost = '0.00';

    #[ORM\ManyToOne(inversedBy: 'maintenances', targetEntity: Vehicle::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Vehicle $vehicle = null;

    #[ORM\ManyToOne(targetEntity: MaintenanceType::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?MaintenanceType $type = null;

    /** @var Collection<int, Attachment> */
    #[ORM\OneToMany(mappedBy: 'maintenance', targetEntity: Attachment::class, orphanRemoval: true)]
    private Collection $attachments;

    public function __construct()
    {
        $this->attachments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(\DateTimeImmutable $date): self
    {
        $this->date = $date;

        return $this;
    }

    public function getMileage(): int
    {
        return $this->mileage;
    }

    public function setMileage(int $mileage): self
    {
        $this->mileage = $mileage;

        return $this;
    }

    public function getCost(): string
    {
        return $this->cost;
    }

    public function setCost(string $cost): self
    {
        $this->cost = $cost;

        return $this;
    }

    public function getVehicle(): ?Vehicle
    {
        return $this->vehicle;
    }

    public function setVehicle(Vehicle $vehicle): self
    {
        if ($this->vehicle === $vehicle) {
            return $this;
        }

        $previousVehicle = $this->vehicle;
        $this->vehicle = $vehicle;
        if ($previousVehicle !== null) {
            $previousVehicle->getMaintenances()->removeElement($this);
        }
        if (!$vehicle->getMaintenances()->contains($this)) {
            $vehicle->getMaintenances()->add($this);
        }

        return $this;
    }

    public function getType(): ?MaintenanceType
    {
        return $this->type;
    }

    public function setType(MaintenanceType $type): self
    {
        $this->type = $type;

        return $this;
    }

    /** @return Collection<int, Attachment> */
    public function getAttachments(): Collection
    {
        return $this->attachments;
    }

    public function addAttachment(Attachment $attachment): self
    {
        if (!$this->attachments->contains($attachment)) {
            $this->attachments->add($attachment);
            $attachment->setMaintenance($this);
        }

        return $this;
    }

    public function removeAttachment(Attachment $attachment): self
    {
        if ($this->attachments->removeElement($attachment) && $attachment->getMaintenance() === $this) {
            $attachment->setMaintenance(null);
        }

        return $this;
    }
}
