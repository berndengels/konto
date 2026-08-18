<?php
namespace App\Providers;

use App\View\Components\Button\BackButton;
use App\View\Components\Button\CreateButton;
use App\View\Components\Button\DeleteButton;
use App\View\Components\Button\EditButton;
use App\View\Components\Button\InfoButton;
use App\View\Components\Button\PrintButton;
use App\View\Components\Button\ResetButton;
use App\View\Components\Button\ShowButton;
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
            'btn-create'    => CreateButton::class,
            'btn-edit'      => EditButton::class,
            'btn-delete'    => DeleteButton::class,
            'btn-back'      => BackButton::class,
            'btn-show'      => ShowButton::class,
            'btn-info'      => InfoButton::class,
            'btn-print'     => PrintButton::class,
            'btn-reset'     => ResetButton::class,
        ]);
    }
}
