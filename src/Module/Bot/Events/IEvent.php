<?php

namespace App\Module\Bot\Events;

use Luzrain\TelegramBotApi\Method;
use Luzrain\TelegramBotApi\Type;

interface IEvent
{
    /**
     * Функция, по которой определяется принадлежность к
     * событию класса, в котором она реализована.
     */
    public function hitTest(Type\Message $message):IEvent;

    /**
     * Проверка на то, что событие сработало
     * @return bool
     */
    public function isHit():bool;

    /**
     * Реализация события
     */
    public function process();
}

