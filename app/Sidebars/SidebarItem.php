<?php

namespace App\Sidebars;

use Closure;

final readonly class SidebarItem
{
    public function __construct(
        public string $title,
        public string $icon,
        public string $url,
        public bool $newTab = false,
        public Closure|bool $visible = true,
        public ?Closure $badge = null,
    ) {}

    public function icon(): string
    {
        return 'fa-solid fa-'.$this->icon;
    }

    public function title(): string
    {
        return __($this->title);
    }

    public function isVisible(): bool
    {
        return $this->visible instanceof Closure
            ? (bool) ($this->visible)()
            : $this->visible;
    }

    public function badge(): mixed
    {
        return $this->badge ? ($this->badge)() : null;
    }
}
