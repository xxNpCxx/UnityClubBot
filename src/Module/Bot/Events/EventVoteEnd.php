<?php

namespace App\Module\Bot\Events;

use Luzrain\TelegramBotApi\Method;
use Luzrain\TelegramBotApi\Type;
use Psr\Log\LoggerInterface;


class EventVoteEnd extends Event implements IEvent
{

    protected bool $isHit = false;

    public function process(): ?Method
    {
        //TODO Логика начисления рейтинга за голосование
        $this->logger->info(
            'Обработка события завершения голосования началась'
        );
        $this->logger->debug(json_encode($this->type, JSON_PRETTY_PRINT| JSON_UNESCAPED_UNICODE));
        $sendedMessage = new Method\SendMessage(
            chatId: $this->type->chat->id,
            text: sprintf("Голосование завершено! \n
            Каждый голосовавший получает +%s рейтинга.", getenv('TELEGRAM_POLL_ANSWER_REWARD')),
            messageThreadId: getenv('TELEGRAM_POLL_THREAD_ID')
        );
        $this->logger->debug(json_encode($this->type->poll, JSON_PRETTY_PRINT| JSON_UNESCAPED_UNICODE));
        $this->logger->info(
            'Обработка события завершения голосования завершена'
        );
        return $sendedMessage;
    }

    public function hitTest(): IEvent
    {
        if (isset($type->poll) && $type->poll->isClosed) {
            $this->isHit = true;
            $this->logger->info('Событие подтверждено => Голосование окончено');
        }

        return $this;
    }
}
