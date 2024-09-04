<?php

namespace App\Module\Bot\Events;

use Luzrain\TelegramBotApi\Type;

abstract class Event
{
    protected ?Type\Message $message = null;
    protected bool $isHit = false;

    public function hitTest(Type\Message $message):IEvent
    {
        if (!empty($message->newChatMembers)) {
            $this->message = $message;
            $this->isHit = true;
        }

        return $this;
    }

    public function isHit(): bool
    {
        return $this->isHit;
    }
}
