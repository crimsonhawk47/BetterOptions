<?php

namespace CodePros\BetterOptions\Models;

use Igniter\Cart\Models\MenuOption as BaseMenuOption;
use Illuminate\Support\Facades\Log;

class MenuOption extends BaseMenuOption
{
    public function addOptionValues($optionValues = []): int
    {
        throw new \Exception('wut');
        return count([1]);
    }
}
