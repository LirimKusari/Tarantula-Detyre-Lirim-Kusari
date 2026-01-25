<?php

namespace App\Providers;

use App\Listeners\DispatchMaintenanceNotification;
use App\Listeners\LogMaintenanceActivity;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [];

    /**
     * The subscriber classes to register.
     *
     * @var array<int, class-string>
     */
    protected $subscribe = [
        LogMaintenanceActivity::class,
        DispatchMaintenanceNotification::class,
    ];

    public function boot(): void{
        //
    }

    public function shouldDiscoverEvents(): bool{
        return false;
    }
}
