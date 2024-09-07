<?php

namespace App\Module\Bot\Events;

use App\Entity\BotPoll;
use App\Module\Bot\Enums\PollStatus;
use Luzrain\TelegramBotApi\Exception\TelegramApiException;
use Luzrain\TelegramBotApi\Method;
use Luzrain\TelegramBotApi\Type\Message;
use Psr\Http\Client\ClientExceptionInterface;


class EventPollCreated extends Event implements IEvent
{

    protected bool $isHit = false;

    /**
     * @throws TelegramApiException
     * @throws ClientExceptionInterface
     */
    public function process(): ?Method
    {
        $this->logger->info(
            'Обработка события создания голосования началась'
        );

        $this->botApi->call(
            new Method\DeleteMessage(
                $this->type->chat->id,
                $this->type->messageId
            )
        );

        $sendedPoll = $this->botApi->call(
            new Method\SendPoll(
                chatId: $this->type->chat->id,
                question: $this->type->poll->question,
                options: $this->type->poll->options,
                messageThreadId: getenv('TELEGRAM_POLL_THREAD_ID'),
                isAnonymous: false,
                allowsMultipleAnswers: $this->type->poll->allowsMultipleAnswers,
                openPeriod: getenv('TELEGRAM_DEFAULT_POLL_TIME')
            )
        );
        $this->logger->info('!!!!!!!!!! !!!!!!!!!!!!!!!!!!!! !!!!!!!!!!');
        $this->logger->info('!!!!!!!!!! ОПРОС ПЕРЕСОЗДАН !!!!!!!!!!');
        $this->logger->info('!!!!!!!!!! !!!!!!!!!!!!!!!!!!!! !!!!!!!!!!');
        $botPoll = new BotPoll();
        $botPoll->setIdPoll($sendedPoll->poll->id);
        $botPoll->setStatus(PollStatus::New);
        $this->entityManager->persist($botPoll);
        $this->entityManager->flush();
        $this->logger->info(
            'Обработка события создания голосования завершена'
        );


        return null;
    }

    public function hitTest(): IEvent
    {
        if ($this->type instanceof Message) {
            $pollCreatedEvent = clone $this->type;
            $isBot = $pollCreatedEvent->from->isBot;
            $messageId = $pollCreatedEvent->messageId;
            $messageThreadId = $pollCreatedEvent->messageThreadId;
            $poll = $pollCreatedEvent->poll;
            $this->logger->info(
                'isBot='.$isBot.PHP_EOL.'messageId='.$messageId.PHP_EOL
                .'thread='.$messageThreadId.PHP_EOL
            );

            if (!$isBot && $poll) {
                $this->isHit = true;
                $this->logger->info(
                    'Событие создания голосования подтверждено'
                );
            } else {
                $this->isHit = false;
            }
        }

        return $this;
    }
}
