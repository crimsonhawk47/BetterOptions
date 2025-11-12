<?php

declare(strict_types=1);

namespace CodePros\BetterOptions\Models\Observers;

use Igniter\Cart\Models\MenuItemOption;
use Illuminate\Support\Facades\Log;

class MenuItemOptionObserver
{
    public function created(MenuItemOption $menuItemOption): void
    {
        $menuOption = $menuItemOption->option()->get()->first();
        $menuItemOption->is_required = $menuOption->is_required_default;
        $menuItemOption->saveOrFail();
    }
}
