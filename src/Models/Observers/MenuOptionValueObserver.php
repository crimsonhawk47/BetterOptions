<?php

declare(strict_types=1);

namespace CodePros\BetterOptions\Models\Observers;

use Igniter\Cart\Models\MenuOptionValue;
use Illuminate\Support\Facades\Log;

class MenuOptionValueObserver
{
    public function created(MenuOptionValue $menuOptionValue): void
    {
        $valueRaw = $menuOptionValue->toArray();
        $menuOption = $menuOptionValue->option()->get()->first();
        $menuItemOptions = $menuOption->menu_options()->get();
        $menuItemOptions->each(function ($MENU_ITEM_OPTION) use ($menuOptionValue, $menuOption, $valueRaw): void {
            $menuItemOptionValue = $menuOption->menu_option_values()->firstOrNew([
                'option_value_id' => $menuOptionValue->getKey(),
                'menu_item_option_values.menu_option_id' => $MENU_ITEM_OPTION->getKey(), 
            ])->fill(array_except($valueRaw, ['option_value_id'])); // $value does not exist. How to get something like this? 

            $menuItemOptionValue->option_value_id = $menuOptionValue->getKey();
            $menuItemOptionValue->menu_option_id = $MENU_ITEM_OPTION->getKey();
            $menuItemOptionValue->saveOrFail();
        });
    }
}
