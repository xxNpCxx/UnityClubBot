<?php

namespace App\Entity;

use App\Repository\VinylMixRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VinylMixRepository::class)]
class VinylMix
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $opa = null;

    #[ORM\Column]
    private ?int $votes = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOpa(): ?string
    {
        return $this->opa;
    }

    public function setOpa(?string $opa): static
    {
        $this->opa = $opa;

        return $this;
    }

    public function getVotes(): ?int
    {
        return $this->votes;
    }

    public function setVotes(int $votes): static
    {
        $this->votes = $votes;

        return $this;
    }
}
