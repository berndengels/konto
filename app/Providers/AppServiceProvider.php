<?php
namespace App\Providers;

use App\View\Components\Table\Action;
use App\View\Components\Table\Table;
use App\View\Components\Table\Td;
use App\View\Components\Table\Tr;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();
        View::share('currentTime', time());

        Blade::components([
            'table' => Table::class,
            'tr' => Tr::class,
            'td' => Td::class,
            'action' => Action::class,
        ]);
    }
}
