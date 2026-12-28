<?php

namespace App\Sidebars;

abstract class Sidebar
{
    /** @return list<SidebarGroup> */
    abstract public function groups(): array;

    public function visibleGroups(): array
    {
        return array_values(
            array_filter($this->groups(), fn (SidebarGroup $group) => $group->isVisible())
        );
    }
}
