<?php

namespace App\Http\Controllers;

use App\Models\Reimbursement;
use App\Models\ReimburseDetail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class ReimburseApprovController extends Controller
{

    public function index(Request $request)
    {
        // Build data for dashboard widgets and filters
        $categories = \App\Models\ParameterDetail::where('parameter_master_id', config('constant.reimbursement_category_master'))
            ->orderBy('order_number')->get();
        $types = \App\Models\ParameterDetail::where('parameter_master_id', config('constant.reimbursement_type_master'))
            ->orderBy('order_number')->get();
        $statuses = \App\Models\ParameterDetail::where('parameter_master_id', config('constant.reimbursement_status_master'))
            ->orderBy('order_number')->get();
        $detailStatuses = \App\Models\ParameterDetail::where('parameter_master_id', config('constant.reimbursement_detail_status_master'))
            ->orderBy('order_number')->get();

        $total_reimbursements = Reimbursement::where('status_reimburse_id', '!=', 73)->count();
        $approved_amount = Reimbursement::where('status_reimburse_id', 75)->sum('total_amount');
        $rejected_amount = Reimbursement::where('status_reimburse_id', 74)->sum('total_amount');

        $categoryLabels = $categories->pluck('value1')->toArray();
        $categoryData = [];
        foreach ($categories as $category) {
            $categoryData[] = Reimbursement::where('status_reimburse_id', '!=', 73)->where('category_reimburse_id', $category->id)->count();
        }

        $statusLabels = $statuses->pluck('value1')->toArray();
        $statusData = [];
        foreach ($statuses as $status) {
            if ((int)$status->id === 73) { $statusData[] = 0; continue; }
            $statusData[] = Reimbursement::where('status_reimburse_id', $status->id)->count();
        }

        return view('dashboard.finance.reimbursement.approval.index', compact(
            'categories', 'types', 'statuses', 'detailStatuses',
            'total_reimbursements', 'approved_amount', 'rejected_amount',
            'categoryLabels', 'categoryData', 'statusLabels', 'statusData'
        ));
    }

    public function getDataTable(Request $request)
    {
        $reimbursements = Reimbursement::with(['categoryReimburse', 'statusReimburse'])
            ->select('reimburse.*')
            ->where('status_reimburse_id', '!=', 73)
            ->orderByDesc('created_at');

        if ($request->input('search.value')) {
            $searchValue = $request->input('search.value');
            $reimbursements->where('title', 'LIKE', '%' . $searchValue . '%');
        }

        if ($request->category_filter) {
            $reimbursements->where('category_reimburse_id', $request->category_filter);
        }
        if ($request->status_filter) {
            $reimbursements->where('status_reimburse_id', $request->status_filter);
        }

        return DataTables::of($reimbursements)
            ->addIndexColumn()
            ->make(true);
    }

    public function approve(Request $request, string $guid)
    {
        $reimburse = Reimbursement::where('guid', $guid)->firstOrFail();
        $reimburse->update([
            'status_reimburse_id' => 75,
            'approved_by_guid' => $request->user()->guid,
            'approve_at' => now(),
        ]);
        $this->recalculateTotals($reimburse);
        return redirect()->back()->with('success', 'Reimbursement approved.');
    }

    public function updateDetail(Request $request, $guid)
    {
        try {
            $detailStatuses = $this->resolveDetailStatusIds();
            $validationRules = [
                'description' => 'sometimes|nullable|string|max:255',
                'type_reimburse_id' => ['sometimes', 'integer', Rule::exists('parameter_details', 'id')->where('parameter_master_id', config('constant.reimbursement_type_master'))],
                'project' => 'sometimes|nullable|string|max:255',
                'amount' => 'sometimes|numeric|min:0',
                'reimbursed_amount' => 'sometimes|nullable|numeric|min:0',
                'reason' => 'sometimes|nullable|string|max:255',
            ];
            $validated = $request->validate($validationRules);

            $detail = ReimburseDetail::where('guid', $guid)->firstOrFail();
            $reimburse = Reimbursement::where('guid', $detail->reimburse_guid)->first();

            // Validasi paid amount tidak melebihi original amount
            if (array_key_exists('reimbursed_amount', $validated)) {
                $amount = (float) ($validated['amount'] ?? $detail->amount);
                $paidAmount = (float) $validated['reimbursed_amount'];
                if ($paidAmount > $amount) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Paid amount cannot exceed the original amount.'
                    ], 422);
                }
            }

            $updateData = [];
            foreach (['description','type_reimburse_id','project','amount','reimbursed_amount','reason'] as $field) {
                if (array_key_exists($field, $validated)) { 
                    $updateData[$field] = $validated[$field]; 
                }
            }

            // ====== KUNCI PERBAIKAN ======
            // Cek status saat ini, jika ada field yang diubah
            if (!empty($updateData)) {
                $currentStatus = $detail->status_reimburse_detail_id;
                $effectiveAmount = (float) ($updateData['amount'] ?? $detail->amount);
                $effectivePaid = (float) ($updateData['reimbursed_amount'] ?? $detail->reimbursed_amount ?? 0);
                
                // HANYA DERIVE STATUS JIKA DETAIL SEDANG DALAM STATUS PENDING
                // Setelah di-edit dari Pending, status tidak akan pernah Pending lagi
                if ((int)$currentStatus === (int)$detailStatuses['pending']) {
                    // Transisi dari Pending ke Approved/Partial/Rejected
                    $derivedStatus = $this->deriveDetailStatusFromPending(
                        (int)$effectiveAmount, 
                        (int)$effectivePaid, 
                        $detailStatuses
                    );
                } else {
                    // Jika sudah tidak Pending, tetap derive dari Approved/Partial/Rejected
                    $derivedStatus = $this->deriveDetailStatusAfterEdit(
                        (int)$effectiveAmount, 
                        (int)$effectivePaid, 
                        $detailStatuses
                    );
                }
                
                $updateData['status_reimburse_detail_id'] = $derivedStatus;
            }

            if (empty($updateData)) {
                return response()->json(['success' => false, 'message' => 'No changes to update.'], 422);
            }

            $updateData['updated_by'] = $request->user()->guid;
            $detail->update($updateData);
            
            if ($reimburse) { 
                $this->recalculateTotals($reimburse); 
            }
            
            return response()->json(['success' => true, 'message' => 'Detail reimbursement berhasil diperbarui.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui detail reimbursement: ' . $e->getMessage()], 500);
        }
    }

    // Helpers (inlined from previous trait)
    private function resolveDetailStatusIds(): array
    {
        $masterId = config('constant.reimbursement_detail_status_master');
        $pending = \App\Models\ParameterDetail::where('parameter_master_id', $masterId)
            ->whereRaw('LOWER(value1) = ?', ['pending'])->value('id') ?? 76;
        $approved = \App\Models\ParameterDetail::where('parameter_master_id', $masterId)
            ->whereRaw('LOWER(value1) = ?', ['approved'])->value('id') ?? 79;
        $rejected = \App\Models\ParameterDetail::where('parameter_master_id', $masterId)
            ->whereRaw('LOWER(value1) = ?', ['rejected'])->value('id') ?? 80;
        $partial = \App\Models\ParameterDetail::where('parameter_master_id', $masterId)
            ->whereRaw('LOWER(value1) = ?', ['partial'])->value('id') ?? 78;
        return [
            'pending' => (int)$pending,
            'approved' => (int)$approved,
            'rejected' => (int)$rejected,
            'partial' => (int)$partial,
        ];
    }

    /**
     * Derive status saat TRANSISI DARI PENDING
     * Ini hanya dipanggil saat detail pertama kali diedit dari status Pending
     * Jika paid = 0, maka langsung Rejected
     */
    private function deriveDetailStatusFromPending(int $amount, int $paid, array $ids): int
    {
        if ($paid <= 0) { 
            return $ids['rejected']; 
        }
        if ($paid >= $amount) { 
            return $ids['approved']; 
        }
        if ($paid > 0 && $paid < $amount) { 
            return $ids['partial']; 
        }
        return $ids['rejected'];
    }

    /**
     * Derive status saat EDIT SETELAH PENDING
     * Ini dipanggil ketika detail sudah pernah diedit sebelumnya (tidak Pending lagi)
     * Logic sama, hanya untuk clarity dan future extension
     */
    private function deriveDetailStatusAfterEdit(int $amount, int $paid, array $ids): int
    {
        if ($paid <= 0) { 
            return $ids['rejected']; 
        }
        if ($paid >= $amount) { 
            return $ids['approved']; 
        }
        if ($paid > 0 && $paid < $amount) { 
            return $ids['partial']; 
        }
        return $ids['rejected'];
    }

    private function recalculateTotals(Reimbursement $reimburse): void
    {
        $total = ReimburseDetail::where('reimburse_guid', $reimburse->guid)->sum('amount');
        $paid = ReimburseDetail::where('reimburse_guid', $reimburse->guid)->sum('reimbursed_amount');
        $reimburse->update(['total_amount' => $total, 'total_paid_amount' => $paid]);
    }
}


