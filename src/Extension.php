<?php

namespace CodePros\BetterOptions;

use CodePros\BetterOptions\Models\Observers\MenuOptionValueObserver;
use Igniter\Cart\Models\MenuOptionValue;
use Igniter\System\Classes\BaseExtension;

/**
 * BetterOptions Extension Information File
 */
class Extension extends BaseExtension
{
    /**
     * Register method, called when the extension is first registered.
     *
     * @return void
     */
    public function register(): void
    {

    }

    /**
     * Boot method, called right before the request route.
     *
     * @return void
     */
    public function boot(): void
    {
        MenuOptionValue::observe(MenuOptionValueObserver::class);
    }

    /**
     * Registers any front-end components implemented in this extension.
     *
     * @return array
     */
    public function registerComponents(): array
    {
        return [
// Remove this line and uncomment the line below to activate
//            'CodePros\BetterOptions\Components\MyComponent' => 'myComponent',
        ];
    }

    /**
     * Registers any admin permissions used by this extension.
     *
     * @return array
     */
    public function registerPermissions(): array
    {
// Remove this line and uncomment block to activate
        return [
//            'Codepros.BetterOptions.SomePermission' => [
//                'description' => 'Some permission',
//                'group' => 'igniter::admin.permissions.name',
//            ],
        ];
    }
}
