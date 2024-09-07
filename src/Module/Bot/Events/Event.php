<?php

namespace App\Module\Bot\Events;

use Doctrine\ORM\EntityManagerInterface;
use Luzrain\TelegramBotApi\BotApi;
use Luzrain\TelegramBotApi\Type;
use Psr\Log\LoggerInterface;

abstract class Event implements IEvent
{
    protected Type|Type\Message|Type\Update $type;
    protected BotApi $botApi;
    protected LoggerInterface $logger;
    protected EntityManagerInterface $entityManager;

    public function __construct(Type $type, BotApi $botApi,
        LoggerInterface $logger, EntityManagerInterface $entityManager
    ) {
        $this->logger = $logger;
        $this->type = $type;
        $this->botApi = $botApi;
        $this->entityManager = $entityManager;
    }

    protected bool $isHit = false;

    public function isHit(): bool
    {
        return $this->isHit;
    }
}
