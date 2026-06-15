<?php

namespace App\Listeners;

use App\Events\TransactionApprovalRequested;
use App\Models\TransactionApproval;
use App\Models\User;
use App\Notifications\TransactionApprovalRequested as TransactionApprovalRequestedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Notifications\DatabaseNotification;
use Spatie\Permission\Models\Role;

class SendTransactionApprovalRequestedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TransactionApprovalRequested $event): void {}
}
