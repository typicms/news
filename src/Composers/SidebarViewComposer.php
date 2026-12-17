<?php

declare(strict_types=1);

namespace TypiCMS\Modules\News\Composers;

use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use TypiCMS\Modules\Sidebar\SidebarGroup;
use TypiCMS\Modules\Sidebar\SidebarItem;
use TypiCMS\Modules\Sidebar\SidebarManager;

class SidebarViewComposer
{
    public function compose(View $view): void
    {
        // Safely retrieve sidebar from view data.
        $sidebar = $view->getData()['sidebar'] ?? null;

        if (! $sidebar instanceof SidebarManager) {
            return;
        }

        if (Gate::denies('read news')) {
            return;
        }

        $sidebar->group(
            __(config()->string('typicms.modules.news.sidebar.group', 'Content')),
            function (SidebarGroup $group): void {
                $group->id = 'content';
                $group->weight = 30;
                $group->addItem(
                    __(config()->string('typicms.modules.news.sidebar.label', 'News')),
                    function (SidebarItem $item): void {
                        $item->id = 'news';
                        $item->icon = config()->string('typicms.modules.news.sidebar.icon');
                        $item->weight = config()->integer('typicms.modules.news.sidebar.weight');
                        $item->route('admin::index-news');
                    },
                );
            },
        );
    }
}
