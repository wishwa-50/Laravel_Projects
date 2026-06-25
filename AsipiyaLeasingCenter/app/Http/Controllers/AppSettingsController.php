<?php

namespace App\Http\Controllers;

use App\Models\AppSettings;
use App\Models\AppSettingsHistory;
use App\Models\Customer;
use App\Models\CustomerLoan;
use App\Models\SettingsDocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AppSettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $settings = AppSettings::first() ?: new AppSettings();
        $documentTypes = [
            'cus_doc' => SettingsDocumentType::where('type', 'cus_doc')->get(),
            'loan_doc' => SettingsDocumentType::where('type', 'loan_doc')->get(),
        ];

        // Check if records exist to lock number format editing
        $hasCustomers = false;
        $hasLoans = false;

        return view('pages.AppSettings', compact('settings', 'documentTypes', 'hasCustomers', 'hasLoans'));
    }

    /**
     * Update General Settings
     */
    public function updateGeneral(Request $request)
    {
        return $this->processUpdate($request, function ($settings, $request) {
            // Label Settings
            $settings->route_label = $request->input('route_label', 'Route');
            $settings->collection_type = $request->input('collection_type', 'fixed');
            $settings->allowed_cycle_days = $request->input('allowed_cycle_days', []);

            // Collection Days
            $days = $request->input('collection_days', []);
            $settings->collection_status_monday = in_array('1', $days);
            $settings->collection_status_tuesday = in_array('2', $days);
            $settings->collection_status_wednesday = in_array('3', $days);
            $settings->collection_status_thursday = in_array('4', $days);
            $settings->collection_status_friday = in_array('5', $days);
            $settings->collection_status_saturday = in_array('6', $days);
            $settings->collection_status_sunday = in_array('0', $days);

            // Transaction Modes
            $settings->collector_account_transaction_mods = $request->input('collector_modes', []);
            $settings->cashier_account_transaction_mods = $request->input('cashier_modes', []);
            $settings->disbursement_transfer_mods = $request->input('disbursement_transfer_modes', []);

            // Document Types Management
            $this->syncDocumentTypes($request, 'cus_doc');
            $this->syncDocumentTypes($request, 'loan_doc');
        }, 'General settings updated successfully');
    }

    /**
     * Helper to sync document types
     */
    private function syncDocumentTypes(Request $request, $type)
    {
        $nameField = "{$type}_name";
        $requiredField = "{$type}_required";

        if ($request->has($nameField)) {
            SettingsDocumentType::where('type', $type)->delete();
            foreach ($request->input($nameField) as $key => $name) {
                if (!empty($name)) {
                    SettingsDocumentType::create([
                        'category' => $name,
                        'type' => $type,
                        'required_status' => $request->input("{$requiredField}.{$key}") == '1'
                    ]);
                }
            }
        }
    }

    /**
     * Update Restrictions Settings
     */
    public function updateRestrictions(Request $request)
    {
        return $this->processUpdate($request, function ($settings, $request) {
            $settings->loan_disbursement_policy = $request->input('loan_disbursement_policy');
            $settings->payment_backdate_status = $request->input('payment_backdate_status') == '1';
            $settings->payment_backdate_max_days = $request->input('payment_backdate_max_days', 0);
            $settings->maximum_loans_for_customer = $request->input('maximum_loans_for_customer', 1);
            $settings->first_installment_max_daily = $request->input('first_installment_max_daily', 0);
            $settings->first_installment_max_weekly = $request->input('first_installment_max_weekly', 0);
            $settings->first_installment_max_monthly = $request->input('first_installment_max_monthly', 0);
            $settings->loan_creation_show_officer_details = $request->input('loan_creation_show_officer_details') == '1';
            $settings->loan_creation_show_product_details = $request->input('loan_creation_show_product_details') == '1';

            // Inputs
            $settings->lc_show_product = $request->input('lc_show_product') == '1';
            $settings->lc_show_product_item = $request->input('lc_show_product_item') == '1';
            $settings->lc_show_loan_amount = $request->input('lc_show_loan_amount') == '1';
            $settings->lc_show_loan_period = $request->input('lc_show_loan_period') == '1';
            $settings->lc_show_interest_rate = $request->input('lc_show_interest_rate') == '1';
            $settings->lc_show_collection_period = $request->input('lc_show_collection_period') == '1';
            $settings->lc_show_config_grid = $request->input('lc_show_config_grid') == '1';
            $settings->lc_show_item_info = $request->input('lc_show_item_info') == '1';

            // Summary
            $settings->lc_show_summary_capital = $request->input('lc_show_summary_capital') == '1';
            $settings->lc_show_summary_interest = $request->input('lc_show_summary_interest') == '1';
            $settings->lc_show_summary_sub_total = $request->input('lc_show_summary_sub_total') == '1';
            $settings->lc_show_summary_installment_charges = $request->input('lc_show_summary_installment_charges') == '1';
            $settings->lc_show_summary_saving = $request->input('lc_show_summary_saving') == '1';
            $settings->lc_show_summary_net_total = $request->input('lc_show_summary_net_total') == '1';
            $settings->lc_show_summary_installment_amount = $request->input('lc_show_summary_installment_amount') == '1';
            $settings->lc_show_summary_disbursement_charges = $request->input('lc_show_summary_disbursement_charges') == '1';
            $settings->lc_show_summary_disbursement_net = $request->input('lc_show_summary_disbursement_net') == '1';
        }, 'Restrictions updated successfully');
    }

    /**
     * Update Number Formats Settings
     */
    public function updateNumberFormates(Request $request)
    {
        return $this->processUpdate($request, function ($settings, $request) {
            // Customer Number Format — only allow changes if no customers exist
            if (!Customer::exists()) {
                $settings->customer_no_format_type = $request->input('customer_no_type');
                $settings->customer_no_format_separator = $request->input('customer_no_separator');
                $settings->customer_no_format = $request->input('customer_no_format');
                $settings->customer_no_format_auto_no = $request->input('customer_no_auto_start', 1);
            }

            // Loan Number Format — only allow changes if no loans exist
            if (!CustomerLoan::exists()) {
                $settings->loan_no_format_type = $request->input('loan_no_type');
                $settings->loan_no_format_separator = $request->input('loan_no_separator');
                $settings->loan_no_format = $request->input('loan_no_format');
            }
        }, 'Number formats updated successfully');
    }

    /**
     * Get Settings History for DataTable
     */
    public function getHistoryDataTable()
    {
        $query = AppSettingsHistory::query();

        return datatables()->eloquent($query)
            ->addColumn('card_content', function ($row) {
                $changes = $row->previous_data ?? [];
                $time = $row->date_time ? \Carbon\Carbon::parse($row->date_time)->format('h:i A') : '--';
                $date = $row->date_time ? \Carbon\Carbon::parse($row->date_time)->format('Y-m-d') : '--';
                $actionTitle = $row->action_title ?? 'Settings Updated';
                $refId = 'SET-' . str_pad($row->id, 5, '0', STR_PAD_LEFT);

                $html = '<div class="history-card-wrapper" data-date="' . $date . '">';
                $html .= '  <div class="card h-card shadow-none border-0 rounded-3">';
                $html .= '    <div class="card-body p-2">';

                $html .= '      <div class="d-flex align-items-center gap-3">';

                // 1. Precise Time Badge
                $html .= '        <div style="min-width: 85px;">';
                $html .= '          <div class="time-badge"><i class="bi bi-clock"></i>' . $time . '</div>';
                $html .= '        </div>';

                // 2. Content section with tighter spacing
                $html .= '        <div class="flex-grow-1 border-start ps-3">';

                $html .= '          <div class="d-flex justify-content-between align-items-center mb-1">';
                $html .= '            <h6 class="history-title fw-bold mb-0" style="font-size: 0.75rem;">' . $actionTitle . '</h6>';
                $html .= '            <span class="ref-tag">#' . $refId . '</span>';
                $html .= '          </div>';

                $html .= '          <div class="row g-1">'; // Ultra-compact gap

                $excludeKeys = ['updated_at', 'created_at', 'id'];
                $foundValidChanges = false;

                foreach ($changes as $key => $change) {
                    if (in_array($key, $excludeKeys)) continue;
                    $foundValidChanges = true;

                    $label = strtoupper(str_replace('_', ' ', $key));
                    $oldVal = is_array($change) ? ($change['old'] ?? null) : null;
                    $newVal = is_array($change) ? ($change['new'] ?? null) : $change;

                    $format = function ($val, $k) {
                        if ($val === null || $val === '') return '<span class="opacity-40">Empty</span>';
                        if (is_string($val) && preg_match('/^\d{4}-\d{2}-\d{2}T/', $val)) {
                            return \Carbon\Carbon::parse($val)->format('M d, Y');
                        }
                        if (is_bool($val) || (is_numeric($val) && ($val == 1 || $val == 0) && str_contains($k, 'status'))) {
                            // Color matching in row
                            return $val ? '<span class="text-success fw-bold">Enabled</span>' : '<span class="text-danger fw-bold">Disabled</span>';
                        }
                        if (is_array($val)) return empty($val) ? 'None' : implode(', ', array_map('strtolower', $val));
                        return $val;
                    };

                    $html .= '  <div class="col-md-6 col-xl-4">';
                    $html .= '    <div class="change-card mb-1">';
                    $html .= '      <div class="history-label">' . $label . '</div>';
                    $html .= '      <div class="d-flex align-items-center gap-2">';
                    $html .= '        <span class="history-value-old">' . $format($oldVal, $key) . '</span>';
                    $html .= '        <i class="bi bi-arrow-right history-arrow"></i>';
                    $html .= '        <span class="history-value-new">' . $format($newVal, $key) . '</span>';
                    $html .= '      </div>';
                    $html .= '    </div>';
                    $html .= '  </div>';
                }

                if (!$foundValidChanges) {
                    $html .= ' <div class="col-12"><p class="text-muted small mb-0 opacity-50 fst-italic">System audit log - no direct settings changed.</p></div>';
                }

                $html .= '          </div>';
                $html .= '        </div>';

                $html .= '      </div>';
                $html .= '    </div>';
                $html .= '  </div>';
                $html .= '</div>';

                return $html;
            })
            ->rawColumns(['card_content'])
            ->make(true);
    }

    /**
     * Common update process handler
     */
    private function processUpdate(Request $request, callable $updateCallback, $successMessage)
    {
        try {
            DB::beginTransaction();

            $settings = AppSettings::first() ?: new AppSettings();
            $oldData = $settings->toArray();

            $updateCallback($settings, $request);

            $settings->save();
            $newData = $settings->refresh()->toArray();

            // Activity Log (Spatie)
            $changedFields = [];
            foreach ($newData as $key => $value) {
                $oldValue = $oldData[$key] ?? null;
                if (json_encode($oldValue) !== json_encode($value)) {
                    $changedFields[$key] = [
                        'old' => $oldValue,
                        'new' => $value
                    ];
                }
            }

            if (!empty($changedFields)) {
                activity()
                    ->performedOn($settings)
                    ->withProperties([
                        'attributes' => $newData,
                        'old' => $oldData,
                        'changes' => $changedFields,
                        'ip' => $request->ip(),
                        'user_agent' => $request->userAgent()
                    ])
                    ->log($successMessage);

                // Also log to AppSettingsHistory table
                AppSettingsHistory::create([
                    'date_time' => now(),
                    'action_title' => $successMessage,
                    'previous_data' => $changedFields,
                    'new_data' => collect($changedFields)->map(fn($v) => $v['new'])->toArray(),
                    'app_settings_id' => $settings->id,
                    'user_id' => user_data('idUser'),
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => $successMessage]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("AppSettingsController update error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update settings: ' . $e->getMessage()], 500);
        }
    }

    public function updateBranch(Request $request)
    {
        // Validate the branch ID
        $request->validate([
            'branch_id' => 'required|integer',
        ]);

        $targetBranchId = $request->branch_id;
        $hasAccess = false;
        $branchName = null;

        // Check in session allowed branches
        $allowedBranches = user_data('branches') ?? [];
        foreach ($allowedBranches as $branch) {
            // Handle array access (expected from session storage)
            // dd($branch['idBranch'] );
            if (isset($branch['idBranch']) && $branch['idBranch'] == $targetBranchId) {
                $hasAccess = true;
                $branchName = $branch['Name'];
                break;
            }
        }

        if (!$hasAccess) {
            return response()->json(['success' => false, 'message' => 'You are not assigned to this branch'], 403);
        }

        // Update session
        session(['branch_id' => $targetBranchId]);
        if ($branchName) {
            session(['branch_name' => $branchName]);
        }

        return response()->json(['success' => true, 'message' => 'Branch updated successfully']);
    }
}
