<?php

namespace Arrocy\Adminer;

use Illuminate\Support\ServiceProvider;

class AdminerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/adminer.php', 'adminer');
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'adminer');

        $this->injectSidebarMenu();
    }

    protected function injectSidebarMenu(): void
    {
        $items = config('menu.sidebar.administration.items');

        if (isset($items)) {
            $items[] = ['label' => 'Adminers', 'icon' => 'fa-solid fa-database', 'route' => 'adminer.index', 'target' => '_blank'];
            config(['menu.sidebar.administration.items' => $items]);
        }
    }
}
