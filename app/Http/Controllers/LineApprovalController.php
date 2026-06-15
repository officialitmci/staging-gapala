<?php

namespace App\Http\Controllers;

use App\Models\TransactionApprovalRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class LineApprovalController extends Controller
{
    /**
     * Display the line approval settings page.
     */
    public function index()
    {
        $approvalRules = TransactionApprovalRule::orderBy('priority')->get();
        $roles = Role::all();

        return view('pages.line-approval.index', compact('approvalRules', 'roles'));
    }

    /**
     * Update the transaction approval rules.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rules' => 'required|array',
            'rules.*.id' => 'required|exists:transaction_approval_rules,id',
            'rules.*.min_amount' => 'required|integer|min:0',
            'rules.*.max_amount' => 'required|integer|min:0',
            'rules.*.required_role' => 'nullable|string', // boleh null untuk Auto Approve
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            foreach ($request->rules as $ruleData) {
                $rule = TransactionApprovalRule::find($ruleData['id']);
                if ($rule) {
                    if ($ruleData['required_role'] === 'auto') {
                        // Jika Auto Approve dipilih
                        $rule->update([
                            'min_amount' => $ruleData['min_amount'],
                            'max_amount' => $ruleData['max_amount'],
                            'required_role' => null,
                            'decision_type' => 'auto_approve',
                        ]);
                    } else {
                        // Jika Role dipilih
                        $rule->update([
                            'min_amount' => $ruleData['min_amount'],
                            'max_amount' => $ruleData['max_amount'],
                            'required_role' => $ruleData['required_role'],
                            'decision_type' => 'role',
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Pengaturan batas approval berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
