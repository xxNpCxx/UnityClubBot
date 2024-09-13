<?php

namespace App\Entity;

use App\Repository\BotPollAnswersRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BotPollAnswersRepository::class)]
class BotPollAnswers
{
    public function __construct(){
        $this->created_at = new \DateTimeImmutable();
    }
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: "SEQUENCE")] // Указание генерации через SEQUENCE
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING)]
    private ?string $id_poll = null;

    #[ORM\Column]
    private ?int $id_bot_user = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private $answer_object = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdPoll(): ?int
    {
        return $this->id_poll;
    }

    public function setIdPoll(int $id_poll): static
    {
        $this->id_poll = $id_poll;

        return $this;
    }

    public function getIdBotUser(): ?int
    {
        return $this->id_bot_user;
    }

    public function setIdBotUser(int $id_bot_user): static
    {
        $this->id_bot_user = $id_bot_user;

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

    public function getAnswerObject(): ?array
    {
        return $this->answer_object;
    }

    public function setAnswerObject($answer_object): static
    {
        $this->answer_object = $answer_object;

        return $this;
    }
}
