<?php

namespace App\Module\Bot\Enums;

enum PollStatus: string
{
    case New = 'new';
    case Finished = 'finished';

    // Метод, который может быть полезен
    public function label(): string
    {
        return match ($this) {
            self::New => 'Новое',
            self::Finished => 'Завершено',

        };
    }
}
