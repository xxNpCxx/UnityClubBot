<?php

namespace App\Module\Bot;

use App\Module\Bot\Events\EventUserVote;
use App\Module\Bot\Events\IEvent;
use Luzrain\TelegramBotApi\Event;
use Luzrain\TelegramBotApi\Type;
use Luzrain\TelegramBotBundle\Attribute\OnEvent;

final class OnMessageController
{
    /**
     * @var IEvent[]
     */
    private static $handledEvents
        = [
            EventUserVote::class,
        ];

    #[OnEvent(Event\Message::class)]
    public function messageHandler(Type\Message $message)
    {
        foreach (self::$handledEvents as $event) {
            $event = (new $event())->hitTest($message);
            if ($event->isHit()) {
                $event->process();
            }
        }
    }
}


