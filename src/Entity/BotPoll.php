<?php

namespace App\Entity;

use App\Module\Bot\Enums\PollStatus;
use App\Repository\BotPollRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BotPollRepository::class)]
class BotPoll
{
    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
    }

    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: "SEQUENCE")] // Указание генерации через SEQUENCE
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING)]
    private ?string $id_poll = null;

    #[ORM\Column(enumType: PollStatus::class)]
    private ?PollStatus $status = null;

    #[ORM\Column]
    private \DateTimeImmutable $created_at;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdPoll(): ?string
    {
        return $this->id_poll;
    }

    public function setIdPoll(string $id_poll): static
    {
        $this->id_poll = $id_poll;

        return $this;
    }

    public function getStatus(): ?PollStatus
    {
        return $this->status;
    }

    public function setStatus(PollStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }
}
