<?php

namespace App\Listeners;

use App\Events\TransactionApprovalDecided;
use App\Models\TransactionApproval;
use App\Models\User;
use App\Notifications\TransactionApprovalStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Notifications\DatabaseNotification;

class SendTransactionApprovalDecidedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TransactionApprovalDecided $event): void
    {
        $approval = TransactionApproval::query()
            ->with(["transaction.loan", "transaction.customer"])
            ->find($event->transactionApprovalId);

        if (!$approval || !$approval->transaction || !$approval->requested_by) {
            return;
        }

        if (
            !in_array(
                $approval->status,
                ["approved", "rejected", "revision_requested"],
                true,
            )
        ) {
            return;
        }

        $user = User::query()->whereKey($approval->requested_by)->first();
        if (!$user) {
            return;
        }

        $notification = new TransactionApprovalStatusChanged($approval);
        $notificationType = TransactionApprovalStatusChanged::class;
        $approvalId = (int) $approval->id;

        $exists = DatabaseNotification::query()
            ->where("notifiable_type", $user::class)
            ->where("notifiable_id", $user->id)
            ->where("type", $notificationType)
            ->where(
                "data",
                "like",
                '%"transaction_approval_id":' . $approvalId . "%",
            )
            ->where(
                "data",
                "like",
                '%"status":"' . (string) $approval->status . '"%',
            )
            ->where("created_at", ">=", now()->subDay())
            ->exists();

        if ($exists) {
            return;
        }

        $user->notify($notification);
    }
}
