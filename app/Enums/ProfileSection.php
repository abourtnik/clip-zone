<?php

namespace App\Enums;

use App\Http\Requests\Profile\ChannelRequest;
use App\Http\Requests\Profile\NotificationsRequest;
use App\Http\Requests\Profile\ProfileRequest;
use Illuminate\Support\Str;

enum ProfileSection: string
{
    case PROFILE = 'profile';
    case CHANNEL = 'channel';
    case NOTIFICATIONS = 'notifications';
    case SOCIALS = 'socials';
    case DEVICES = 'devices';
    case SUBSCRIPTION = 'subscription';
    case PASSWORD = 'password';
    case DELETE = 'delete';

    public function label(): string
    {
        return match ($this) {
            self::DELETE => __('Account deletion'),
            default => __(Str::headline($this->value)),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DELETE => 'danger',
            default => 'primary',
        };
    }

    public function view(): string
    {
        return "users.profile.sections.{$this->value}";
    }

    public function isDefault(): bool
    {
        return $this === self::PROFILE;
    }

    public function editUrl(): string
    {
        return route('profile.edit', ['section' => $this->isDefault() ? null : $this->value]);
    }

    public static function editValues(): array
    {
        return array_map(
            fn (self $s) => $s->value,
            array_filter(self::cases(), fn (self $s) => !$s->isDefault()),
        );
    }

    public static function updateValues(): array
    {
        return [
            self::CHANNEL->value,
            self::NOTIFICATIONS->value,
        ];
    }

    public function requestClass(): string
    {
        return match ($this) {
            self::PROFILE => ProfileRequest::class,
            self::CHANNEL => ChannelRequest::class,
            self::NOTIFICATIONS => NotificationsRequest::class,
        };
    }
}
