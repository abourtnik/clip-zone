<?php

namespace App\Sidebars;

use Closure;

final readonly class SidebarGroup
{
    /** @var list<SidebarItem> */
    public array $items;

    public function __construct(
        public ?string $title = null,
        public Closure|bool $visible = true,
        SidebarItem ...$items,
    ) {
        $this->items = $items;
    }

    /** @return list<SidebarItem> */
    public function visibleItems(): array
    {
        return array_values(array_filter($this->items, fn (SidebarItem $item) => $item->isVisible()));
    }

    public function isVisible(): bool
    {
        $visible = $this->visible instanceof Closure ? (bool) ($this->visible)() : $this->visible;

        return $visible && $this->visibleItems() !== [];
    }

    public static function make(SidebarItem ...$items): self
    {
        return new self(null, true, ...$items);
    }

    public function title(string $title): self
    {
        return new self($title, $this->visible, ...$this->items);
    }

    public function when(Closure|bool $visible): self
    {
        return new self($this->title, $visible, ...$this->items);
    }
}
