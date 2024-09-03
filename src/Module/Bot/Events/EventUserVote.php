<?php

namespace App\Module\Bot\Events;

use Luzrain\TelegramBotApi\Type;


class EventUserVote extends Event implements IEvent
{
    protected ?Type\Message $message = null;
    protected bool $isHit = false;

    public function process()
    {
        //TODO Логика начисления рейтинга за голосование
    }
}
