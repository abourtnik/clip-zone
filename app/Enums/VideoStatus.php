<?php

namespace App\Enums;

use App\Enums\Traits\Listable;

enum VideoStatus: int
{
    use Listable;

    case PUBLIC = 0;
    case PRIVATE = 1;
    case SCHEDULED = 2;
    case UNLISTED = 3;
    case DRAFT = 4;
    case BANNED = 5;
    case FAILED = 6;

    public static function getAll(): array
    {
        return self::get();
    }

    public static function getActive(): array
    {
        return [
            self::PUBLIC->value => ucfirst(strtolower(self::PUBLIC->name)),
            self::PRIVATE->value => ucfirst(strtolower(self::PRIVATE->name)),
            self::SCHEDULED->value => ucfirst(strtolower(self::SCHEDULED->name)),
            self::UNLISTED->value => ucfirst(strtolower(self::UNLISTED->name)),
        ];
    }

    public static function validStatus(): array
    {

        return [
            self::PUBLIC->value,
            self::PRIVATE->value,
            self::SCHEDULED->value,
            self::UNLISTED->value,
        ];
    }

    public static function publishable(): array
    {
        return [self::PUBLIC->value, self::UNLISTED->value, self::DRAFT->value];
    }

    public function dateColumn(): string
    {
        return match ($this) {
            self::PRIVATE, self::DRAFT, self::FAILED => 'created_at',
            self::SCHEDULED => 'scheduled_at',
            default => 'published_at',
        };
    }

    public function dateLabel(): string
    {
        return match ($this) {
            self::PRIVATE, self::DRAFT, self::FAILED => __('Uploaded'),
            self::SCHEDULED => __('Scheduled'),
            default => __('Published'),
        };
    }
}
