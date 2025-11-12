<?php

namespace CodePros\BetterOptions;

use CodePros\BetterOptions\Models\Observers\MenuItemOptionObserver;
use CodePros\BetterOptions\Models\Observers\MenuOptionValueObserver;
use Igniter\Cart\Models\MenuOptionValue;
use Igniter\System\Classes\BaseExtension;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Igniter\Cart\Http\Controllers\Menus;
use Igniter\Cart\Models\MenuOption;
use Igniter\Admin\Widgets\Form;
use Igniter\Cart\Models\MenuItemOption;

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
    public function register(): void {}

    /**
     * Boot method, called right before the request route.
     *
     * @return void
     */
    public function boot(): void
    {
        MenuOptionValue::observe(MenuOptionValueObserver::class);
        MenuItemOption::observe(MenuItemOptionObserver::class);

        Event::listen('admin.form.extendFields', function (Form $widget, $fields) {
            $controller = $widget->getController();
            if ($controller instanceof Menus && $widget->model instanceof MenuOption) {
                $widget->addFields([
                    'is_required_default' => [
                        'label' => 'Is required?',
                        'type' => 'switch',
                    ],
                ]);
                Log::info($widget->getFields());
            }
        });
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
