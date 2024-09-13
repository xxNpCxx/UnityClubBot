<?php
/*
namespace App\Module\Bot\Events;

use Luzrain\TelegramBotApi\Method;
use Luzrain\TelegramBotApi\Type;
use Psr\Log\LoggerInterface;


class EventPollAnswer extends Event implements IEvent
{

    protected bool $isHit = false;

    public function process(): ?Method
    {
    }

    public function hitTest(): IEvent
    {
//        $this->type->pollAnswer
        if (isset($this->type->poll) && $this->type->poll->) {
            $this->isHit = true;
            $this->logger->info('Событие подтверждено => Голосование окончено');
        }

        return $this;
    }
}*/
