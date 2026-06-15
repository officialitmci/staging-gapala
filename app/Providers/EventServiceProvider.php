<?php

namespace App\Providers;

use App\Events\TransactionApprovalDecided;
use App\Events\TransactionApprovalRequested;
use App\Listeners\SendTransactionApprovalDecidedNotification;
use App\Listeners\SendTransactionApprovalRequestedNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TransactionApprovalRequested::class => [
            SendTransactionApprovalRequestedNotification::class,
        ],
        TransactionApprovalDecided::class => [
            SendTransactionApprovalDecidedNotification::class,
        ],
    ];
}
