<?php

use App\Models\Customer;
use App\Models\TransactionApprovalRule;
use App\Models\User;
use App\Services\TransactionApprovalService;
use Spatie\Permission\Models\Role;

it('requires approval only for new customers with a required role rule', function () {
    TransactionApprovalRule::create([
        'min_amount' => 10000001,
        'max_amount' => 100000000,
        'decision_type' => 'role',
        'required_role' => 'Supervisor',
        'priority' => 20,
        'is_active' => true,
    ]);

    $service = new TransactionApprovalService;
    $customer = new Customer(['is_new' => true]);

    expect($service->requiresApprovalForNewLoan($customer, 15000000))->toBeTrue()
        ->and($service->resolveRequiredRoleRuleForAmount(15000000)?->required_role)
        ->toBe('Supervisor');
});

it('auto approves new customers when the matching rule has no required role', function () {
    TransactionApprovalRule::create([
        'min_amount' => 0,
        'max_amount' => 10000000,
        'decision_type' => 'role',
        'required_role' => 'Supervisor',
        'priority' => 10,
        'is_active' => true,
    ]);

    $service = new TransactionApprovalService;
    $customer = new Customer(['is_new' => true]);

    expect($service->requiresApprovalForNewLoan($customer, 5000000))->toBeFalse()
        ->and($service->resolveRequiredRoleRuleForAmount(5000000))
        ->toBeNull();
});

it('auto approves existing customers even when a required role rule matches', function () {
    TransactionApprovalRule::create([
        'min_amount' => 10000001,
        'max_amount' => 100000000,
        'decision_type' => 'role',
        'required_role' => 'Supervisor',
        'priority' => 20,
        'is_active' => true,
    ]);

    $service = new TransactionApprovalService;
    $customer = new Customer(['is_new' => false]);

    expect($service->requiresApprovalForNewLoan($customer, 15000000))->toBeFalse();
});

it('allows higher amount roles and superadmin to approve lower required roles', function () {
    TransactionApprovalRule::create([
        'min_amount' => 0,
        'max_amount' => 10000000,
        'decision_type' => 'role',
        'required_role' => 'Kasir',
        'priority' => 30,
        'is_active' => true,
    ]);

    TransactionApprovalRule::create([
        'min_amount' => 10000001,
        'max_amount' => 100000000,
        'decision_type' => 'role',
        'required_role' => 'Supervisor',
        'priority' => 20,
        'is_active' => true,
    ]);

    TransactionApprovalRule::create([
        'min_amount' => 100000001,
        'max_amount' => null,
        'decision_type' => 'role',
        'required_role' => 'Admin',
        'priority' => 10,
        'is_active' => true,
    ]);

    $service = new TransactionApprovalService;

    expect($service->canRoleApproveRequiredRole('Admin', 'Supervisor'))->toBeTrue()
        ->and($service->canRoleApproveRequiredRole('Supervisor', 'Kasir'))->toBeTrue()
        ->and($service->canRoleApproveRequiredRole('Kasir', 'Supervisor'))->toBeFalse()
        ->and($service->canRoleApproveRequiredRole('Superadmin', 'Admin'))->toBeTrue();
});

it('checks a users roles with the amount hierarchy', function () {
    TransactionApprovalRule::create([
        'min_amount' => 10000001,
        'max_amount' => 100000000,
        'decision_type' => 'role',
        'required_role' => 'Supervisor',
        'priority' => 20,
        'is_active' => true,
    ]);

    TransactionApprovalRule::create([
        'min_amount' => 100000001,
        'max_amount' => null,
        'decision_type' => 'role',
        'required_role' => 'Admin',
        'priority' => 10,
        'is_active' => true,
    ]);

    Role::create(['name' => 'Admin']);

    $user = User::factory()->create();
    $user->assignRole('Admin');

    $service = new TransactionApprovalService;

    expect($service->canUserApproveRequiredRole($user, 'Supervisor'))->toBeTrue();
});
