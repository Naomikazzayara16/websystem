<?php

namespace App\Http\Controllers;

use App\Models\Reimbursement;
use App\Models\ReimburseDetail;
use App\Models\ParameterDetail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\Reimbursement\InsertReimbursementRequest;
use App\Http\Requests\Reimbursement\EditReimbursementRequest;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ReimburseRequestController extends Controller
{

    public function index(Request $request)
    {
        // Build data for dashboard widgets and filters
        $categories = ParameterDetail::where('parameter_master_id', config('constant.reimbursement_category_master'))
            ->orderBy('order_number')->get();
        $types = ParameterDetail::where('parameter_master_id', config('constant.reimbursement_type_master'))
            ->orderBy('order_number')->get();
        $statuses = ParameterDetail::where('parameter_master_id', config('constant.reimbursement_status_master'))
            ->orderBy('order_number')->get();
        $detailStatuses = ParameterDetail::where('parameter_master_id', config('constant.reimbursement_detail_status_master'))
            ->orderBy('order_number')->get();

        $total_reimbursements = Reimbursement::count();
        $approved_amount = Reimbursement::where('status_reimburse_id', 75)->sum('total_amount');
        $rejected_amount = Reimbursement::where('status_reimburse_id', 74)->sum('total_amount');

        $categoryLabels = $categories->pluck('value1')->toArray();
        $categoryData = [];
        foreach ($categories as $category) {
            $categoryData[] = Reimbursement::where('category_reimburse_id', $category->id)->count();
        }

        $statusLabels = $statuses->pluck('value1')->toArray();
        $statusData = [];
        foreach ($statuses as $status) {
            $statusData[] = Reimbursement::where('status_reimburse_id', $status->id)->count();
        }

        return view('dashboard.finance.reimbursement.request.index', compact(
            'categories', 'types', 'statuses', 'detailStatuses',
            'total_reimbursements', 'approved_amount', 'rejected_amount',
            'categoryLabels', 'categoryData', 'statusLabels', 'statusData'
        ));
    }

    public function getDataTable(Request $request)
    {
        $currentUserGuid = session('guid');
        $roleName = session('role_name');
        
        $reimbursements = Reimbursement::with(['categoryReimburse', 'statusReimburse'])
            ->select('reimburse.*')
            ->where('created_by', $currentUserGuid)
            ->orderByDesc('created_at');

        // Request page shows all statuses

        if ($request->input('search.value')) {
            $searchValue = $request->input('search.value');
            $reimbursements->where('title', 'LIKE', '%' . $searchValue . '%');
        }
        if ($request->filled('search')) {
            $searchValue = $request->input('search');
            $reimbursements->where('title', 'LIKE', '%' . $searchValue . '%');
        }
        if ($request->input('search_value')) {
            $searchValue = $request->input('search_value');
            $reimbursements->where('title', 'LIKE', '%' . $searchValue . '%');
        }
        if ($request->category_filter) {
            $reimbursements->where('category_reimburse_id', $request->category_filter);
        }
        if ($request->status_filter) {
            $reimbursements->where('status_reimburse_id', $request->status_filter);
        }
        if ($request->category) {
            $reimbursements->where('category_reimburse_id', $request->category);
        }
        if ($request->status) {
            $reimbursements->where('status_reimburse_id', $request->status);
        }

        return DataTables::of($reimbursements)
            ->addIndexColumn()
            ->addColumn('category_reimburse', function ($row) {
                $cat = $row->categoryReimburse;
                return $cat ? [
                    'id' => $cat->id,
                    'value1' => $cat->value1,
                    'value2' => $cat->value2,
                    'value3' => $cat->value3,
                    'icon' => $cat->icon,
                ] : null;
            })
            ->addColumn('status_reimburse', function ($row) {
                $st = $row->statusReimburse;
                return $st ? [
                    'id' => $st->id,
                    'value1' => $st->value1,
                    'value2' => $st->value2,
                    'value3' => $st->value3,
                    'icon' => $st->icon,
                ] : null;
            })
            ->make(true);
    }

    public function create(InsertReimbursementRequest $request)
    {
        try {
            $statusAction = $request->input('status_action');
            $statusId = $statusAction === 'submit' ? 74 : 73;
            $currentUserGuid = session('guid');
            // Ensure numeric after potential front-end Rupiah formatting
            $totalAmount = $request->total_amount;
            if (is_string($totalAmount)) { $totalAmount = preg_replace('/[^0-9]/', '', $totalAmount); }
            $totalAmount = (int) ($totalAmount ?? 0);
            $reimburse = Reimbursement::create([
                'guid' => Str::uuid(),
                'title' => $request->title,
                'category_reimburse_id' => $request->category_reimburse_id,
                'total_amount' => $totalAmount,
                'status_reimburse_id' => $statusId,
                'created_by' => $currentUserGuid,
            ]);

            $detailStatuses = $this->resolveDetailStatusIds();
            if ($request->has('details') && is_array($request->details)) {
                foreach ($request->details as $detail) {
                    if (!empty($detail['type_reimburse_id']) && isset($detail['amount'])) {
                        $rawAmount = $detail['amount'] ?? 0;
                        if (is_string($rawAmount)) { $rawAmount = preg_replace('/[^0-9]/', '', $rawAmount); }
                        $amount = (int)$rawAmount;
                        $rawPaid = $detail['reimbursed_amount'] ?? 0;
                        if (is_string($rawPaid)) { $rawPaid = preg_replace('/[^0-9]/', '', $rawPaid); }
                        $paid = (int)$rawPaid;
                        if ($paid < 0) { $paid = 0; }
                        if ($paid > $amount) { $paid = $amount; }
                        // Derive status strictly from paid vs amount: paid<=0 => Rejected
                        $detailStatusId = $this->deriveDetailStatus($amount, $paid, $detailStatuses);
                        ReimburseDetail::create([
                            'guid' => Str::uuid(),
                            'reimburse_guid' => $reimburse->guid,
                            'description' => $detail['description'] ?? '',
                            'type_reimburse_id' => $detail['type_reimburse_id'],
                            'project' => $detail['project'] ?? '',
                            'amount' => $amount,
                            'reimbursed_amount' => $paid,
                            'status_reimburse_detail_id' => $detailStatusId,
                            'created_by' => $currentUserGuid,
                        ]);
                    }
                }
            }

            $this->recalculateTotals($reimburse);
            return redirect()->route('finance-reimbursement-request-view-data')->with('success', 'created data successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('data_failed', $request->all())->with('error', 'Gagal menambahkan reimbursement: ' . $e->getMessage());
        }
    }

    public function show(Request $request, $guid)
    {
        $reimburse = Reimbursement::with([
            'categoryReimburse' => fn($q) => $q->select('id', 'value1', 'value2', 'value3', 'icon'),
            'statusReimburse' => fn($q) => $q->select('id', 'value1', 'value2', 'value3', 'icon'),
            'createdBy' => fn($q) => $q->select('guid', 'name'),
            'approvedBy' => fn($q) => $q->select('guid', 'name'),
            'paidBy' => fn($q) => $q->select('guid', 'name'),
            'details.typeReimburse' => fn($q) => $q->select('id', 'value1', 'value2', 'value3', 'icon'),
            'details.statusReimburseDetail' => fn($q) => $q->select('id', 'value1', 'value2', 'value3', 'icon'),
            'details.createdBy' => fn($q) => $q->select('guid', 'name'),
            'details.updatedBy' => fn($q) => $q->select('guid', 'name'),
        ])->where('guid', $guid)->firstOrFail();

        $roleName = session('role_name');
        $permissions = session('permission_access');
        $modulePerm = is_array($permissions) && isset($permissions['finance-reimbursement']) ? $permissions['finance-reimbursement'] : [];
        $hasFinanceRead = isset($modulePerm['is_read']) && (int)$modulePerm['is_read'] === 1;
        $hasFinanceUpdate = isset($modulePerm['is_update']) && (int)$modulePerm['is_update'] === 1;
        $isOwner = $reimburse->created_by === session('guid');
        $hasApprovalAccess = $hasFinanceRead || $hasFinanceUpdate;
        if ($roleName !== 'Super Admin' && !$isOwner && !$hasApprovalAccess) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(['data' => $reimburse]);
    }

    public function update(EditReimbursementRequest $request, $guid)
    {
        $reimburse = Reimbursement::where('guid', $guid)->firstOrFail();

        $roleName = session('role_name');
        if ((int)$reimburse->status_reimburse_id === 75) {
            return redirect()->route('finance-reimbursement-request-view-data')->with('error', 'Reimbursement with Finish status cannot be edited.');
        }
        if (in_array($roleName, ['User', 'Admin'])) {
            if ((int)$reimburse->status_reimburse_id !== 73) {
                return redirect()->route('finance-reimbursement-request-view-data')->with('error', 'You can only edit reimbursement in Draft status.');
            }
        }

        try {
            $currentUserGuid = session('guid');
            $updatePayload = [
                'title' => $request->title_edit,
                'category_reimburse_id' => $request->category_reimburse_id_edit,
                'updated_by' => $currentUserGuid,
            ];

            $statusAction = $request->input('status_action');
            if ($statusAction === 'submit') {
                $updatePayload['status_reimburse_id'] = 74;
            } else {
                $updatePayload['status_reimburse_id'] = 73;
            }

            $reimburse->update($updatePayload);

            $detailStatuses = $this->resolveDetailStatusIds();
            if ($request->has('details') && is_array($request->details)) {
                foreach ($request->details as $detail) {
                    $isNew = isset($detail['is_new']) ? filter_var($detail['is_new'], FILTER_VALIDATE_BOOLEAN) : false;
                    if ($isNew) {
                        if (isset($detail['type_reimburse_id']) && !empty($detail['type_reimburse_id']) && isset($detail['amount']) && $detail['amount'] > 0) {
                            $rawAmount = $detail['amount'] ?? 0;
                            if (is_string($rawAmount)) { $rawAmount = preg_replace('/[^0-9]/', '', $rawAmount); }
                            $amount = (int)$rawAmount;
                            $rawPaid = $detail['reimbursed_amount'] ?? 0;
                            if (is_string($rawPaid)) { $rawPaid = preg_replace('/[^0-9]/', '', $rawPaid); }
                            $paid = (int)$rawPaid;
                            if ($paid < 0) { $paid = 0; }
                            if ($paid > $amount) { $paid = $amount; }
                            // Derive status strictly from paid vs amount: paid<=0 => Rejected
                            $detailStatusId = $this->deriveDetailStatus($amount, $paid, $detailStatuses);
                            ReimburseDetail::create([
                                'guid' => Str::uuid(),
                                'reimburse_guid' => $reimburse->guid,
                                'description' => $detail['description'] ?? '',
                                'type_reimburse_id' => $detail['type_reimburse_id'],
                                'project' => $detail['project'] ?? '',
                                'amount' => $amount,
                                'reimbursed_amount' => $paid,
                                'status_reimburse_detail_id' => $detailStatusId,
                                'reason' => $detail['reason'] ?? null,
                                'created_by' => $currentUserGuid,
                            ]);
                        }
                    }
                }
            }

            $this->recalculateTotals($reimburse);
            return redirect()->route('finance-reimbursement-request-view-data')->with('success', 'updated data successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('data_failed_edit', $request->all())->with('error', 'Gagal memperbarui reimbursement: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $guid)
    {
        $reimburse = Reimbursement::where('guid', $guid)->firstOrFail();
        $permissions = session('permission_access');
        $roleName = session('role_name');

        $hasDeletePermission = isset($permissions['finance-reimbursement']['is_delete']) && $permissions['finance-reimbursement']['is_delete'] == 1;
        if ($roleName === 'Super Admin') { $hasDeletePermission = true; }
        if (!$hasDeletePermission) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to delete reimbursements.'], 403);
        }
        if (in_array($roleName, ['User', 'Admin'])) {
            if ((int)$reimburse->status_reimburse_id !== 73) {
                return response()->json(['success' => false, 'message' => 'You can only delete reimbursements in Draft status.'], 400);
            }
        }
        if ((int)$reimburse->status_reimburse_id === 75) {
            return response()->json(['success' => false, 'message' => 'Reimbursement with Finish status cannot be deleted.'], 400);
        }

        try {
            $reimburse->delete();
            return response()->json(['success' => true, 'message' => 'Reimbursement deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete reimbursement: ' . $e->getMessage()], 500);
        }
    }

    public function updateDetail(Request $request, $guid)
    {
        $roleName = session('role_name');
        try {
            if ($request->has('status_reimburse_detail_id')) {
                $request->request->remove('status_reimburse_detail_id');
            }

            // Normalize Rupiah-formatted inputs before validation
            $mergePayload = [];
            if ($request->has('amount')) {
                $val = $request->input('amount');
                if (is_string($val)) { $val = preg_replace('/[^0-9]/', '', $val); }
                $mergePayload['amount'] = $val === '' ? null : (int)$val;
            }
            if ($request->has('reimbursed_amount')) {
                $val = $request->input('reimbursed_amount');
                if (is_string($val)) { $val = preg_replace('/[^0-9]/', '', $val); }
                $mergePayload['reimbursed_amount'] = $val === '' ? null : (int)$val;
            }
            if (!empty($mergePayload)) { $request->merge($mergePayload); }

            $detailStatuses = $this->resolveDetailStatusIds();
            $validationRules = [
                'description' => 'sometimes|nullable|string|max:255',
                'type_reimburse_id' => ['sometimes', 'integer', Rule::exists('parameter_details', 'id')->where('parameter_master_id', config('constant.reimbursement_type_master'))],
                'project' => 'sometimes|nullable|string|max:255',
                'amount' => 'sometimes|numeric|min:0',
                'reimbursed_amount' => 'sometimes|nullable|numeric|min:0',
            ];
            $validationRules['reason'] = 'sometimes|nullable|string|max:255';
            $validated = $request->validate($validationRules);

            $detail = ReimburseDetail::where('guid', $guid)->firstOrFail();
            $reimburse = Reimbursement::where('guid', $detail->reimburse_guid)->first();

            $updateData = [];
            $allowedFields = ['description', 'type_reimburse_id', 'project', 'amount'];
            // On Request page only Super Admin can directly set status/reason
            if ($roleName === 'Super Admin') {
                $allowedFields[] = 'status_reimburse_detail_id';
                $allowedFields[] = 'reason';
            }
            foreach ($allowedFields as $field) {
                if (array_key_exists($field, $validated)) {
                    if ($field === 'status_reimburse_detail_id' && is_null($validated[$field])) { continue; }
                    $updateData[$field] = $validated[$field];
                }
            }

            if (array_key_exists('reimbursed_amount', $validated)) {
                $amount = (float) $detail->amount;
                $reimbursedAmount = (float) ($validated['reimbursed_amount'] ?? 0);
                if ($reimbursedAmount < 0) { $reimbursedAmount = 0; }
                if ($reimbursedAmount > $amount) {
                    return response()->json(['success' => false, 'message' => 'Paid amount cannot exceed the original amount.'], 422);
                }
                $updateData['reimbursed_amount'] = $reimbursedAmount;
            }
            if (array_key_exists('reimbursed_amount', $updateData) || !array_key_exists('status_reimburse_detail_id', $updateData)) {
                $amount = (float) ($updateData['amount'] ?? $detail->amount);
                $paid = (float) ($updateData['reimbursed_amount'] ?? $detail->reimbursed_amount);
                $derived = $this->deriveDetailStatus((int)$amount, (int)$paid, $detailStatuses);
                $updateData['status_reimburse_detail_id'] = $derived;
                if ($paid >= $amount) { $updateData['reimbursed_amount'] = $amount; }
            }

            // Ensure status is derived and updated even if no other fields changed
            if (empty($updateData)) {
                $amount = (float) $detail->amount;
                $paid = (float) $detail->reimbursed_amount;
                $derived = $this->deriveDetailStatus((int)$amount, (int)$paid, $detailStatuses);
                $updateData['status_reimburse_detail_id'] = $derived;
            }

            $updateData['updated_by'] = session('guid');
            $detail->update($updateData);
            if ($reimburse) { $this->recalculateTotals($reimburse); }

            return response()->json(['success' => true, 'message' => 'Detail reimbursement berhasil diperbarui.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui detail reimbursement: ' . $e->getMessage()], 500);
        }
    }

    public function destroyDetail($guid)
    {
        $roleName = session('role_name');
        try {
            $detail = ReimburseDetail::where('guid', $guid)->firstOrFail();
            $reimburse = Reimbursement::where('guid', $detail->reimburse_guid)->first();
            if (in_array($roleName, ['User', 'Admin'])) {
                if ($reimburse && (int)$reimburse->status_reimburse_id !== 73) {
                    return response()->json(['success' => false, 'message' => 'You can only delete details from reimbursements in Draft status.'], 403);
                }
            }
            $detail->delete();
            if ($reimburse) {
                $recalculatedTotal = ReimburseDetail::where('reimburse_guid', $reimburse->guid)->sum('amount');
                $recalculatedTotalPaid = ReimburseDetail::where('reimburse_guid', $reimburse->guid)->sum('reimbursed_amount');
                $reimburse->update(['total_amount' => $recalculatedTotal, 'total_paid_amount' => $recalculatedTotalPaid]);
            }
            return response()->json(['success' => true, 'message' => 'Detail reimbursement berhasil dihapus.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus detail reimbursement: ' . $e->getMessage()], 500);
        }
    }

    // Helpers (inlined from previous trait)
    private function resolveDetailStatusIds(): array
    {
        $masterId = config('constant.reimbursement_detail_status_master');
        $pending = ParameterDetail::where('parameter_master_id', $masterId)
            ->whereRaw('LOWER(value1) = ?', ['pending'])->value('id') ?? 89;
        $approved = ParameterDetail::where('parameter_master_id', $masterId)
            ->whereRaw('LOWER(value1) = ?', ['approved'])->value('id') ?? 79;
        $rejected = ParameterDetail::where('parameter_master_id', $masterId)
            ->whereRaw('LOWER(value1) = ?', ['rejected'])->value('id') ?? 80;
        $partial = ParameterDetail::where('parameter_master_id', $masterId)
            ->whereRaw('LOWER(value1) = ?', ['partial'])
            ->value('id') ?? 78;
        return [
            'pending' => (int)$pending,
            'approved' => (int)$approved,
            'rejected' => (int)$rejected,
            'partial' => (int)$partial,
        ];
    }

    private function deriveDetailStatus(int $amount, int $paid, array $ids): int
    {
        // On updates, Pending should no longer be used. Map to Approved/Partial/Rejected only.
        if ($paid <= 0) { return $ids['rejected']; }
        if ($paid >= $amount) { return $ids['approved']; }
        if ($paid > 0 && $paid < $amount) { return $ids['partial']; }
        return $ids['rejected'];
    }

    private function recalculateTotals(Reimbursement $reimburse): void
    {
        $total = ReimburseDetail::where('reimburse_guid', $reimburse->guid)->sum('amount');
        $paid = ReimburseDetail::where('reimburse_guid', $reimburse->guid)->sum('reimbursed_amount');
        $reimburse->update(['total_amount' => $total, 'total_paid_amount' => $paid]);
    }
}


