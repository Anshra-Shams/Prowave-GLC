<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Complaint;
use App\Models\ComplaintHomeService;
use App\Models\ComplaintStatusLog;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\ComplaintReplacement;
use App\Models\DamagedStock;
use App\Models\StockMovement;
use App\Models\WarehouseStock;
use Milon\Barcode\DNS1D;

class ComplaintController extends Controller
{
    // ─── Index ───────────────────────────────────────────────────

    public function index(Request $request)
    {
        $user     = Auth::user();
        $isSuperAdmin = $user->hasRole('super admin');

        $query = Complaint::with(['branch', 'customer', 'createdByUser', 'replacements'])
            ->orderBy('id', 'desc');

        // Branch filter for non-super-admins
        if (!$isSuperAdmin) {
            $query->where('branch_id', $user->branch_id);
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('scenario_type')) {
            $query->where('scenario_type', $request->scenario_type);
        }
        if ($request->filled('branch_id') && $isSuperAdmin) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('complaint_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('complaint_date', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('complaint_no', 'like', "%$s%")
                  ->orWhere('customer_name', 'like', "%$s%")
                  ->orWhere('customer_mobile', 'like', "%$s%")
                  ->orWhere('product_name', 'like', "%$s%");
            });
        }

        $complaints = $query->paginate(20)->withQueryString();
        $branches   = $isSuperAdmin ? Branch::orderBy('name')->get() : collect();

        return view('admin_panel.complaints.index', compact('complaints', 'branches'));
    }

    // ─── Create ──────────────────────────────────────────────────

    public function create()
    {
        $branches  = Branch::orderBy('name')->get();
        $customers = Customer::orderBy('customer_name')->get();
        $products  = Product::orderBy('item_name')->get();
        $user      = Auth::user();

        return view('admin_panel.complaints.create', compact('branches', 'customers', 'products', 'user'));
    }

    // ─── Store ───────────────────────────────────────────────────

    public function store(Request $request)
    {
        $hasMultiple = is_array($request->products) && count($request->products) > 0;

        $rules = [
            'scenario_type'    => 'required|in:walk_in,remote,home_service',
            'branch_id'        => 'required|exists:branches,id',
            'customer_name'    => 'required|string|max:255',
            'customer_mobile'  => 'nullable|string|max:20',
            'customer_address' => 'nullable|string',
            'complaint_date'   => 'required|date',
            'photo_path'       => 'nullable|image|max:4096',
            // Home service fields
            'technician_name'  => 'nullable|required_if:scenario_type,home_service|string|max:255',
            'visit_date'       => 'nullable|required_if:scenario_type,home_service|date',
            'visiting_charges' => 'nullable|numeric|min:0',
        ];

        if ($hasMultiple) {
            $rules['products']                      = 'required|array|min:1';
            $rules['products.*.product_id']         = 'nullable|exists:products,id';
            $rules['products.*.product_name']       = 'nullable|string|max:255';
            $rules['products.*.product_serial']     = 'nullable|string|max:100';
            $rules['products.*.product_model']      = 'nullable|string|max:100';
            $rules['products.*.is_product_part']    = 'nullable';
            $rules['products.*.product_part_name']  = 'nullable|required_if:products.*.is_product_part,1|string|max:255';
            $rules['products.*.issue_description']  = 'nullable|string';
            $rules['issue_description']             = 'required|string';
            $rules['is_product_part']               = 'nullable';
            $rules['product_part_name']             = 'nullable|required_if:is_product_part,1|string|max:255';
        } else {
            $rules['issue_description'] = 'required|string';
            $rules['product_name']      = 'nullable|string|max:255';
            $rules['product_serial']    = 'nullable|string|max:100';
            $rules['product_model']     = 'nullable|string|max:100';
            $rules['is_product_part']   = 'nullable';
            $rules['product_part_name'] = 'nullable|required_if:is_product_part,1|string|max:255';
        }

        $request->validate($rules);

        $branchId = $request->branch_id;

        // Handle photo upload (shared across items if uploaded)
        $photoPath = null;
        if ($request->hasFile('photo_path')) {
            $photoPath = $request->file('photo_path')
                ->store('complaint-photos', 'public');
        }

        $items = $hasMultiple ? array_values($request->products) : [[
            'product_id'        => $request->product_id ?: null,
            'product_name'      => $request->product_name,
            'product_serial'    => $request->product_serial,
            'product_model'     => $request->product_model,
            'is_product_part'   => $request->has('is_product_part') ? (bool)$request->is_product_part : false,
            'product_part_name' => $request->product_part_name,
            'issue_description' => $request->issue_description,
        ]];

        $createdComplaints = [];

        foreach ($items as $item) {
            $complaintNo = Complaint::generateComplaintNo($branchId);

            $rawIsPart = $item['is_product_part'] ?? $request->input('is_product_part', '0');
            $isPart = !empty($rawIsPart) && (string)$rawIsPart === '1';
            $partName = $item['product_part_name'] ?? $request->product_part_name;
            $issueDesc = $item['issue_description'] ?? $request->issue_description;

            $complaint = Complaint::create([
                'complaint_no'      => $complaintNo,
                'branch_id'         => $branchId,
                'scenario_type'     => $request->scenario_type,
                'customer_id'       => $request->customer_id ?: null,
                'customer_name'     => $request->customer_name,
                'customer_mobile'   => $request->customer_mobile,
                'customer_address'  => $request->customer_address,
                'product_id'        => !empty($item['product_id']) ? $item['product_id'] : null,
                'product_name'      => $item['product_name'] ?? null,
                'product_serial'    => $item['product_serial'] ?? null,
                'product_model'     => $item['product_model'] ?? null,
                'is_product_part'   => $isPart,
                'product_part_name' => $isPart ? $partName : null,
                'issue_description' => $issueDesc,
                'complaint_date'    => $request->complaint_date,
                'photo_path'        => $photoPath,
                'status'            => 'pending',
                'created_by'        => Auth::id(),
            ]);

            // Generate barcode and save
            $this->generateAndSaveBarcode($complaint);

            // Log initial status
            ComplaintStatusLog::create([
                'complaint_id' => $complaint->id,
                'old_status'   => null,
                'new_status'   => 'pending',
                'notes'        => 'Complaint registered.',
                'changed_by'   => Auth::id(),
            ]);

            // If home_service scenario, create first visit record
            if ($request->scenario_type === 'home_service' && $request->filled('technician_name')) {
                ComplaintHomeService::create([
                    'complaint_id'     => $complaint->id,
                    'technician_name'  => $request->technician_name,
                    'visit_date'       => $request->visit_date,
                    'visit_time'       => $request->visit_time,
                    'visiting_charges' => $request->visiting_charges ?? 0,
                    'visit_notes'      => $request->visit_notes,
                    'visit_status'     => 'scheduled',
                    'created_by'       => Auth::id(),
                ]);

                // Set in_progress when home service is scheduled
                $complaint->update(['status' => 'in_progress']);
            }

            $createdComplaints[] = $complaint;
        }

        if (count($createdComplaints) === 1) {
            $single = $createdComplaints[0];
            return redirect()->route('complaints.show', $single->id)
                ->with('success', "Complaint {$single->complaint_no} registered successfully!");
        }

        $nos = collect($createdComplaints)->pluck('complaint_no')->implode(', ');
        return redirect()->route('complaints.index')
            ->with('success', count($createdComplaints) . " complaints registered successfully: {$nos}");
    }

    public function show($id)
    {
        $complaint = Complaint::with([
            'branch',
            'customer',
            'product',
            'createdByUser',
            'resolvedByUser',
            'homeServices.createdByUser',
            'statusLogs.changedByUser',
            'replacements.issuedProduct',
            'replacements.collectedDamagedProduct',
            'replacements.createdByUser',
        ])->findOrFail($id);

        // Also fetch all products for the replacement modal search dropdown
        $productsList = \App\Models\Product::orderBy('item_name')->get();

        return view('admin_panel.complaints.show', compact('complaint', 'productsList'));
    }

    // ─── Edit ────────────────────────────────────────────────────

    public function edit($id)
    {
        $complaint = Complaint::findOrFail($id);
        $branches  = Branch::orderBy('name')->get();
        $customers = Customer::orderBy('customer_name')->get();
        $products  = Product::orderBy('item_name')->get();

        return view('admin_panel.complaints.edit', compact('complaint', 'branches', 'customers', 'products'));
    }

    // ─── Update ──────────────────────────────────────────────────

    public function update(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_mobile'  => 'nullable|string|max:20',
            'customer_address' => 'nullable|string',
            'issue_description'=> 'required|string',
            'status'           => 'required|in:pending,in_progress,resolved,closed',
            'resolution_type'  => 'nullable|in:exchanged,repaired,refunded,pending_stock,none',
            'resolution_notes' => 'nullable|string',
            'repair_price'     => 'nullable|numeric|min:0',
            'is_product_part'   => 'nullable',
            'product_part_name' => 'nullable|required_if:is_product_part,1|string|max:255',
        ]);

        $oldStatus = $complaint->status;

        $hasProductsArray = is_array($request->products) && count($request->products) > 0;
        $firstItem = $hasProductsArray ? array_values($request->products)[0] : null;

        $complaint->update([
            'customer_id'      => $request->customer_id ?: null,
            'customer_name'    => $request->customer_name,
            'customer_mobile'  => $request->customer_mobile,
            'customer_address' => $request->customer_address,
            'product_id'       => $hasProductsArray ? (!empty($firstItem['product_id']) ? $firstItem['product_id'] : null) : ($request->product_id ?: $complaint->product_id),
            'product_name'     => $hasProductsArray ? ($firstItem['product_name'] ?? null) : $request->product_name,
            'product_serial'   => $hasProductsArray ? ($firstItem['product_serial'] ?? null) : $request->product_serial,
            'product_model'    => $hasProductsArray ? ($firstItem['product_model'] ?? null) : $request->product_model,
            'is_product_part'   => $request->has('is_product_part') ? (bool)$request->is_product_part : false,
            'product_part_name' => $request->product_part_name,
            'issue_description'=> $request->issue_description,
            'status'           => $request->status,
            'resolution_type'  => $request->resolution_type,
            'resolution_notes' => $request->resolution_notes,
            'repair_price'     => $request->repair_price ?? 0.00,
            'resolved_date'    => $request->resolved_date,
            'resolved_by'      => in_array($request->status, ['resolved', 'closed']) ? Auth::id() : $complaint->resolved_by,
        ]);

        // If additional products were added during edit, create separate complaints for them
        if ($hasProductsArray && count($request->products) > 1) {
            $extraItems = array_slice(array_values($request->products), 1);
            $isPart = $request->has('is_product_part') && (string)$request->is_product_part === '1';

            foreach ($extraItems as $item) {
                $newNo = Complaint::generateComplaintNo($complaint->branch_id);
                $newComplaint = Complaint::create([
                    'complaint_no'      => $newNo,
                    'branch_id'         => $complaint->branch_id,
                    'scenario_type'     => $complaint->scenario_type,
                    'customer_id'       => $complaint->customer_id,
                    'customer_name'     => $request->customer_name,
                    'customer_mobile'   => $request->customer_mobile,
                    'customer_address'  => $request->customer_address,
                    'product_id'        => !empty($item['product_id']) ? $item['product_id'] : null,
                    'product_name'      => $item['product_name'] ?? null,
                    'product_serial'    => $item['product_serial'] ?? null,
                    'product_model'     => $item['product_model'] ?? null,
                    'is_product_part'   => $isPart,
                    'product_part_name' => $isPart ? $request->product_part_name : null,
                    'issue_description' => $request->issue_description,
                    'complaint_date'    => $complaint->complaint_date,
                    'photo_path'        => $complaint->photo_path,
                    'status'            => 'pending',
                    'created_by'        => Auth::id(),
                ]);

                $this->generateAndSaveBarcode($newComplaint);

                ComplaintStatusLog::create([
                    'complaint_id' => $newComplaint->id,
                    'old_status'   => null,
                    'new_status'   => 'pending',
                    'notes'        => "Complaint registered (added from {$complaint->complaint_no}).",
                    'changed_by'   => Auth::id(),
                ]);
            }
        }

        // Log status change
        if ($oldStatus !== $request->status) {
            ComplaintStatusLog::create([
                'complaint_id' => $complaint->id,
                'old_status'   => $oldStatus,
                'new_status'   => $request->status,
                'notes'        => $request->status_note ?? 'Status updated.',
                'changed_by'   => Auth::id(),
            ]);
        }

        return redirect()->route('complaints.show', $complaint->id)
            ->with('success', 'Complaint updated successfully!');
    }

    // ─── Destroy ─────────────────────────────────────────────────

    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->delete();

        return redirect()->route('complaints.index')
            ->with('success', 'Complaint deleted.');
    }

    // ─── Print Slip (Customer Receipt) ───────────────────────────

    public function printSlip($id)
    {
        $complaint = Complaint::with(['branch', 'customer', 'product'])->findOrFail($id);
        return view('admin_panel.complaints.print_slip', compact('complaint'));
    }

    // ─── Print Tag (Product Sticker) ─────────────────────────────

    public function printTag($id)
    {
        $complaint = Complaint::with(['branch'])->findOrFail($id);
        return view('admin_panel.complaints.print_tag', compact('complaint'));
    }

    // ─── Add Home Service ─────────────────────────────────────────

    public function addHomeService($id)
    {
        $complaint = Complaint::findOrFail($id);
        return view('admin_panel.complaints.partials.home_service_form', compact('complaint'));
    }

    public function storeHomeService(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $request->validate([
            'technician_name'  => 'required|string|max:255',
            'visit_date'       => 'required|date',
            'visiting_charges' => 'nullable|numeric|min:0',
        ]);

        ComplaintHomeService::create([
            'complaint_id'     => $complaint->id,
            'technician_name'  => $request->technician_name,
            'visit_date'       => $request->visit_date,
            'visit_time'       => $request->visit_time,
            'visiting_charges' => $request->visiting_charges ?? 0,
            'charges_paid'     => $request->has('charges_paid'),
            'visit_notes'      => $request->visit_notes,
            'visit_status'     => $request->visit_status ?? 'scheduled',
            'created_by'       => Auth::id(),
        ]);

        // Update complaint status to in_progress if still pending
        if ($complaint->status === 'pending') {
            $complaint->update(['status' => 'in_progress']);
            ComplaintStatusLog::create([
                'complaint_id' => $complaint->id,
                'old_status'   => 'pending',
                'new_status'   => 'in_progress',
                'notes'        => 'Home service visit scheduled.',
                'changed_by'   => Auth::id(),
            ]);
        }

        return redirect()->route('complaints.show', $complaint->id)
            ->with('success', 'Home service visit added successfully!');
    }

    // ─── Update Home Service Status ──────────────────────────────

    public function updateHomeService(Request $request, $id)
    {
        $service = ComplaintHomeService::findOrFail($id);
        $service->update([
            'visit_status'  => $request->visit_status,
            'visit_notes'   => $request->visit_notes,
            'charges_paid'  => $request->has('charges_paid'),
        ]);

        return redirect()->route('complaints.show', $service->complaint_id)
            ->with('success', 'Visit updated.');
    }

    // ─── AJAX: Change Status ──────────────────────────────────────

    public function changeStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $oldStatus = $complaint->status;

        $request->validate([
            'status'                   => 'required|in:pending,in_progress,resolved,closed',
            'resolution_type'          => 'nullable|in:exchanged,repaired,refunded,pending_stock,none',
            'resolution_notes'         => 'nullable|string',
            'refund_return_product_id' => 'nullable|exists:products,id',
            'refund_return_qty'        => 'nullable|numeric|min:0.01',
            'refund_issue_product_id'  => 'nullable|exists:products,id',
            'refund_issue_qty'         => 'nullable|numeric|min:0.01',
        ]);

        try {
            DB::transaction(function () use ($request, $complaint, $oldStatus) {
                $branchId = $complaint->branch_id;
                $extraNotes = [];

                if ($request->resolution_type === 'refunded') {
                    // 1. Returned product goes into clean shop stock (NOT damaged_stocks)
                    if ($request->filled('refund_return_product_id') && (float) $request->refund_return_qty > 0) {
                        $returnProductId = (int) $request->refund_return_product_id;
                        $returnQty       = (float) $request->refund_return_qty;

                        $returnStock = WarehouseStock::lockForUpdate()->firstOrCreate([
                            'branch_id'    => $branchId,
                            'warehouse_id' => null,
                            'product_id'   => $returnProductId,
                        ], [
                            'quantity' => 0,
                        ]);
                        $returnStock->quantity = (float) $returnStock->quantity + $returnQty;
                        $returnStock->save();

                        StockMovement::create([
                            'branch_id'  => $branchId,
                            'product_id' => $returnProductId,
                            'type'       => 'in',
                            'qty'        => $returnQty,
                            'ref_type'   => 'COMPLAINT_REFUND_RETURN',
                            'ref_id'     => $complaint->id,
                            'note'       => "Returned to clean stock from Complaint #{$complaint->complaint_no} (Refund)",
                        ]);

                        $extraNotes[] = "Returned to clean stock (Product #{$returnProductId}, Qty: {$returnQty})";
                    }

                    // 2. Given/exchanged product is deducted from clean shop stock
                    if ($request->filled('refund_issue_product_id') && (float) $request->refund_issue_qty > 0) {
                        $issueProductId = (int) $request->refund_issue_product_id;
                        $issueQty       = (float) $request->refund_issue_qty;

                        $issueStock = WarehouseStock::lockForUpdate()
                            ->where('branch_id', $branchId)
                            ->whereNull('warehouse_id')
                            ->where('product_id', $issueProductId)
                            ->first();

                        if (!$issueStock || (float) $issueStock->quantity < $issueQty) {
                            $avail = $issueStock ? (float) $issueStock->quantity : 0;
                            throw new \Exception("Insufficient clean shop stock for given product (Available: {$avail}, Required: {$issueQty}).");
                        }

                        $issueStock->quantity = (float) $issueStock->quantity - $issueQty;
                        $issueStock->save();

                        StockMovement::create([
                            'branch_id'  => $branchId,
                            'product_id' => $issueProductId,
                            'type'       => 'out',
                            'qty'        => $issueQty,
                            'ref_type'   => 'COMPLAINT_REFUND_ISSUE',
                            'ref_id'     => $complaint->id,
                            'note'       => "Issued from clean stock for Complaint #{$complaint->complaint_no} (Refund Exchange)",
                        ]);

                        $extraNotes[] = "Issued from clean stock (Product #{$issueProductId}, Qty: {$issueQty})";
                    }
                }

                $complaint->update([
                    'status'           => $request->status,
                    'resolution_type'  => $request->resolution_type ?? $complaint->resolution_type,
                    'resolution_notes' => $request->resolution_notes ?? $complaint->resolution_notes,
                    'resolved_date'    => in_array($request->status, ['resolved', 'closed']) ? now() : $complaint->resolved_date,
                    'resolved_by'      => in_array($request->status, ['resolved', 'closed']) ? Auth::id() : $complaint->resolved_by,
                ]);

                $logNote = $request->notes ?? "Status changed to {$request->status}.";
                if (!empty($extraNotes)) {
                    $logNote .= ' | ' . implode(' | ', $extraNotes);
                }

                ComplaintStatusLog::create([
                    'complaint_id' => $complaint->id,
                    'old_status'   => $oldStatus,
                    'new_status'   => $request->status,
                    'notes'        => $logNote,
                    'changed_by'   => Auth::id(),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully.',
                'status'  => $request->status,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    // ─── WhatsApp Share Link ──────────────────────────────────────

    public function whatsappShare($id)
    {
        $complaint  = Complaint::with(['branch'])->findOrFail($id);
        $branchName = $complaint->branch ? $complaint->branch->name : 'N/A';
        $productName = $complaint->product_name ?? '-';
        $mobile      = $complaint->customer_mobile ?? '-';
        $date        = $complaint->complaint_date->format('d M Y');

        $msg  = "*Complaint Registered - Prowave*\n\n";
        $msg .= "Complaint No: {$complaint->complaint_no}\n";
        $msg .= "Date: {$date}\n";
        $msg .= "Customer: {$complaint->customer_name}\n";
        $msg .= "Mobile: {$mobile}\n";
        $msg .= "Product: {$productName}\n";
        $msg .= "Issue: {$complaint->issue_description}\n";
        $msg .= "Branch: {$branchName}\n";
        $msg .= "\nPlease keep your complaint number for tracking.";

        $encoded = urlencode($msg);
        $link    = "https://wa.me/?text={$encoded}";

        return response()->json(['link' => $link]);
    }

    // ─── Customer Search (AJAX) ───────────────────────────────────

    public function searchCustomers(Request $request)
    {
        $term = $request->get('q', '');
        $customers = Customer::where('customer_name', 'like', "%{$term}%")
            ->orWhere('mobile', 'like', "%{$term}%")
            ->select('id', 'customer_name', 'mobile', 'address')
            ->limit(20)
            ->get();

        return response()->json($customers);
    }

    // ─── Barcode Generation ───────────────────────────────────────

    private function generateAndSaveBarcode(Complaint $complaint): void
    {
        try {
            $d = new DNS1D();
            $png = $d->getBarcodePNG($complaint->complaint_no, 'C128', 2, 60, [0, 0, 0], true);

            $dir      = storage_path('app/public/complaint-barcodes');
            if (!file_exists($dir)) {
                mkdir($dir, 0775, true);
            }
            $filename = 'complaint_' . $complaint->id . '.png';
            file_put_contents("{$dir}/{$filename}", base64_decode($png));

            $complaint->update(['barcode_path' => 'complaint-barcodes/' . $filename]);
        } catch (\Exception $e) {
            // Barcode generation failed silently — complaint is still saved
        }
    }

    // ─── Resolve Repair Details (Technician Form) ──────────────────
    public function resolveRepair(Request $request, $id)
    {
        \Log::info('resolveRepair HIT', ['id' => $id, 'input' => $request->except('_token')]);

        $complaint = Complaint::with(['branch'])->findOrFail($id);
        $oldStatus = $complaint->status;

        $validator = \Validator::make($request->all(), [
            'repair_action'                => 'required|in:repaired,unrepairable',
            'resolution_notes'             => 'nullable|string',
            'repair_price'                 => 'nullable|numeric|min:0',
            'issued_product_id'            => 'required_if:repair_action,unrepairable|nullable|exists:products,id',
            'quantity'                     => 'required_if:repair_action,unrepairable|nullable|numeric|min:0.001',
            'is_issued_part'               => 'nullable',
            'issued_part_name'             => 'nullable|string|max:255',
            'collect_damaged'              => 'nullable',
            'collected_damaged_product_id' => 'nullable|exists:products,id',
            'damaged_qty'                  => 'nullable|numeric|min:0.001',
            'is_collected_part'            => 'nullable',
            'collected_part_name'          => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            \Log::error('resolveRepair VALIDATION FAILED', ['errors' => $validator->errors()->toArray()]);
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request, $complaint, $oldStatus) {
                if ($request->repair_action === 'repaired') {
                    // Repaired successfully flow
                    $complaint->update([
                        'status'           => 'resolved',
                        'resolution_type'  => 'repaired',
                        'resolution_notes' => $request->resolution_notes,
                        'repair_price'     => $request->repair_price ?? 0.00,
                        'resolved_date'    => now(),
                        'resolved_by'      => Auth::id(),
                    ]);

                    ComplaintStatusLog::create([
                        'complaint_id' => $complaint->id,
                        'old_status'   => $oldStatus,
                        'new_status'   => 'resolved',
                        'notes'        => 'Complaint resolved via repair technical details form. Repair price: ' . ($request->repair_price ?? 0.00),
                        'changed_by'   => Auth::id(),
                    ]);
                } else {
                    // Unrepairable exchange flow
                    $branchId  = $complaint->branch_id;
                    $productId = $request->issued_product_id;
                    $qty       = (float) $request->quantity;

                    // Generate Slip number
                    $branchName = $complaint->branch->name ?? 'SH';
                    $branchCode = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $branchName), 0, 3));
                    $year = date('Y');
                    $rand = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
                    $slipNo = "RPL-{$branchCode}-{$year}-{$rand}";

                    // 1. Create Complaint Replacement Log marked as pending
                    $replacement = ComplaintReplacement::create([
                        'complaint_id'                 => $complaint->id,
                        'replacement_slip_no'          => $slipNo,
                        'issued_product_id'            => $productId,
                        'quantity'                     => $qty,
                        'is_issued_part'               => $request->is_issued_part ? 1 : 0,
                        'issued_part_name'             => $request->is_issued_part ? $request->issued_part_name : null,
                        'source_location_type'         => null,
                        'source_warehouse_id'          => null,
                        'collect_damaged'              => $request->collect_damaged ? 1 : 0,
                        'collected_damaged_product_id' => $request->collect_damaged ? $request->collected_damaged_product_id : null,
                        'damaged_qty'                  => $request->collect_damaged ? (float) $request->damaged_qty : 0.0,
                        'is_collected_part'            => $request->is_collected_part ? 1 : 0,
                        'collected_part_name'          => $request->is_collected_part ? $request->collected_part_name : null,
                        'damaged_status'               => $request->collect_damaged ? 'retained_at_shop' : 'none',
                        'claim_status'                 => 'pending',
                        'claimed_at'                   => null,
                        'claimed_by'                   => null,
                        'created_by'                   => Auth::id(),
                    ]);

                    // 2. If damaged part is collected, increment shop-retained damaged stock immediately
                    if ($request->collect_damaged && $request->collected_damaged_product_id) {
                        $damagedStock = DamagedStock::firstOrCreate([
                            'branch_id'    => $branchId,
                            'warehouse_id' => null, // Shop level
                            'product_id'   => $request->collected_damaged_product_id,
                            'is_part'      => $request->is_collected_part ? 1 : 0,
                            'part_name'    => $request->is_collected_part ? $request->collected_part_name : null,
                        ], [
                            'quantity' => 0.0
                        ]);

                        $damagedStock->quantity += (float) $request->damaged_qty;
                        $damagedStock->save();
                    }

                    // 3. Update Complaint
                    $complaint->update([
                        'status'           => 'resolved',
                        'resolution_type'  => 'exchanged',
                        'resolution_notes' => $request->resolution_notes,
                        'repair_price'     => 0.00,
                        'resolved_date'    => now(),
                        'resolved_by'      => Auth::id(),
                    ]);

                    // 4. Log status
                    $itemLabel = ($replacement->is_issued_part && $replacement->issued_part_name) 
                        ? ($replacement->issuedProduct->item_name ?? 'Item') . ' (Part: ' . $replacement->issued_part_name . ')'
                        : ($replacement->issuedProduct->item_name ?? 'Item');

                    ComplaintStatusLog::create([
                        'complaint_id' => $complaint->id,
                        'old_status'   => $oldStatus,
                        'new_status'   => 'resolved',
                        'notes'        => 'Complaint resolved via unrepairable exchange. Pending replacement slip generated: ' . $slipNo . ' for: ' . $itemLabel . ' Qty: ' . $qty,
                        'changed_by'   => Auth::id(),
                    ]);

                    // Store replacement ID in session to redirect to print after transaction
                    session(['last_replacement_id' => $replacement->id]);
                }
            });

            // If unrepairable exchange — redirect directly to print slip
            if ($request->repair_action === 'unrepairable') {
                $replacementId = session('last_replacement_id');
                return redirect()->route('complaints.replacements.print-slip', $replacementId)
                    ->with('success', '✅ Replacement slip generated! Please print and give to customer.');
            }

            return redirect()->route('complaints.show', $complaint->id)
                ->with('success', '✅ Complaint successfully marked as RESOLVED and processed!');
        } catch (\Exception $e) {
            \Log::error('resolveRepair ERROR', ['msg' => $e->getMessage(), 'line' => $e->getLine(), 'file' => $e->getFile()]);
            return redirect()->back()->with('error', '❌ ' . $e->getMessage())->withInput();
        }
    }
}
