<?php

namespace App\Providers;

use App\Session\DatabaseSessionHandlerWithTimestamps;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\TransactionApproval;
use App\Models\BranchLog;
use App\Models\FinancialApproval;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\BookDeletion;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment(["production", "staging"])) {
            URL::forceScheme("https");
        }

        Session::extend("database", function ($app) {
            $connection = $app["db"]->connection(config("session.connection"));
            $table = config("session.table");
            $minutes = config("session.lifetime");

            return new DatabaseSessionHandlerWithTimestamps(
                $connection,
                $table,
                $minutes,
            );
        });

        View::composer('*', function ($view) {
            $approvalGadaiCount = TransactionApproval::where(
                'status',
                TransactionApproval::STATUS_PENDING
            )->count();

            $approvalTutupKasirCount = BranchLog::where(
                'status_closing',
                'waiting'
            )->count();

            $user = Auth::user();

            $approvalBukaKasirCount = BranchLog::where('status_opening', 'waiting')
                ->when($user && !$user->hasRole('Superadmin') && $user->branch_id, function ($query) use ($user) {
                    $query->where('branch_id', $user->branch_id);
                })
                ->count();

            $approvalHapusBukuCount = BookDeletion::where(
                'status',
                'waiting'
            )->count();

            $approvalCustomerCount = Customer::whereNotNull('pending_data')
            ->where('approval_status', 'pending')
            ->count();

            $approvalBarangCount =
            Item::where('approval_status', 'pending')->count() +
            Item::where('deletion_status', 'pending')->count() +
            Brand::where('deletion_status', 'pending')->count() +
            Category::where('deletion_status', 'pending')->count();

            $approvalKeuanganCount = 0;

            $user = Auth::user();

            if ($user) {
                $financialQuery = FinancialApproval::query()
                    ->where('status', 'pending');

                if ($user->hasRole('Superadmin')) {
                    $financialQuery->whereIn('type', ['setor', 'penarikan_uang_kelebihan', 'alokasi_uang_kelebihan']);
                }
                elseif ($user->hasRole('Supervisor')) {
                    $financialQuery->whereIn('type', ['setor', 'penarikan_uang_kelebihan', 'alokasi_uang_kelebihan']);

                    if ($user->branch_id) {
                        $financialQuery->where('to_branch_id', $user->branch_id);
                    }
                }
                else {
                    $financialQuery->whereNotIn('type', ['setor', 'penarikan_uang_kelebihan', 'alokasi_uang_kelebihan']);

                    if ($user->branch_id) {
                        $financialQuery->where('to_branch_id', $user->branch_id);
                    }
                }

                $approvalKeuanganCount = $financialQuery->count();
            }

            $view->with([
                'approvalGadaiCount' => $approvalGadaiCount,
                'approvalTutupKasirCount' => $approvalTutupKasirCount,
                'approvalBukaKasirCount' => $approvalBukaKasirCount,
                'approvalBarangCount' => $approvalBarangCount,
                'approvalKeuanganCount' => $approvalKeuanganCount,
                'approvalCustomerCount' => $approvalCustomerCount,
                'approvalHapusBukuCount' => $approvalHapusBukuCount,
            ]);
        });
    }
}
