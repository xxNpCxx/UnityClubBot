<?php

namespace App\Module\Bot;

use App\Module\Bot\Events\EventNewUserJoined;
use App\Module\Bot\Events\EventPollCreated;
use App\Module\Bot\Events\IEvent;
use Doctrine\ORM\EntityManagerInterface;
use Luzrain\TelegramBotApi\BotApi;
use Luzrain\TelegramBotApi\Event;
use Luzrain\TelegramBotApi\Method;
use Luzrain\TelegramBotApi\Type;
use Luzrain\TelegramBotBundle\Attribute\OnEvent;
use Psr\Log\LoggerInterface;

final class OnMessageController
{
    private LoggerInterface $logger;
    private BotApi $botApi;
    private EntityManagerInterface $entityManager;

    public function __construct(LoggerInterface $logger,BotApi $botApi, EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
        $this->botApi = $botApi;
        $this->logger = $logger;
    }

    /**
     * @var IEvent[]
     */
    private static $handledEvents
        = [
            EventNewUserJoined::class,
            EventPollCreated::class
        ];

    #[OnEvent(Event\Message::class,1)]
    public function messageHandler(Type $type):?Method
    {
        $this->logger->info('messageHandler начался');
        if(isset($type->message->chat)){
            $this->logger->info($type->message->chat->id);
        }
        foreach (self::$handledEvents as $eventClass) {
            $event = new $eventClass($type, $this->botApi,$this->logger,$this->entityManager);
            $event->hitTest(); // Выполняем hitTest
            if ($event->isHit()) {
                $this->logger->info(
                    'Hit test на событие:'.$eventClass.' прошел успешно.'
                );
                $result = null;
                try{
                    $this->logger->info('process на событие:'.$eventClass.' запущен.');
                  $result = $event->process();
                }catch (\Exception $exception){
                    $this->logger->info('Ошибка во время выполнения process: '.$eventClass.' .');
                    $this->logger->error($exception);
                }
                return $result; // Обрабатываем, если событие было обнаружено
            } else {
                $this->logger->info(
                    'Hit test на событие:'.$eventClass.' не прошел.'
                );
            }
        }
        return null;
    }

}


