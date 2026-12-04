@extends('admin_panel.layout.app')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

    .rv-page { background: #f0f4f8; min-height: 100vh; padding: 1.5rem; }

    /* Header */
    .rv-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        border-radius: 14px;
        padding: 1.25rem 1.75rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 6px 20px rgba(37,99,235,0.25);
    }
    .rv-header h3 { color: #fff; font-weight: 700; font-size: 1.3rem; margin: 0; }
    .rv-header p  { color: rgba(255,255,255,0.75); margin: 0; font-size: 0.82rem; }
    .rv-badge {
        background: rgba(255,255,255,0.18);
        color: #fff;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 8px;
        padding: 0.5rem 1.25rem;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 1px;
    }

    /* Card */
    .rv-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.07);
        overflow: hidden;
        margin-bottom: 1.25rem;
    }
    .rv-card-header {
        padding: 0.9rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-weight: 600;
        font-size: 0.92rem;
        border-bottom: 1px solid #f0f4f8;
    }
    .rv-card-header.green  { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
    .rv-card-header.blue   { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
    .rv-card-header.gray   { background: #f8fafc; color: #475569; border-color: #e2e8f0; }
    .rv-card-body { padding: 1.5rem; }

    /* Form Controls */
    .form-label { font-size: 0.8rem; font-weight: 600; color: #475569; margin-bottom: 0.35rem; display: block; }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1.5px solid #e2e8f0;
        padding: 0.55rem 0.75rem;
        font-size: 0.875rem;
        transition: border-color 0.2s, box-shadow 0.2s;
        width: 100%;
        background: #fff;
    }
    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        outline: none;
    }
    .form-control[readonly] { background: #f8fafc; color: #94a3b8; }

    /* Balance Info Strip */
    .balance-strip {
        background: linear-gradient(90deg, #eff6ff, #f0fdf4);
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 0.75rem 1.25rem;
        margin-top: 0.75rem;
        display: flex;
        gap: 2rem;
        align-items: center;
        flex-wrap: wrap;
        font-size: 0.83rem;
    }
    .balance-strip .bl-item { display: flex; flex-direction: column; gap: 2px; }
    .balance-strip .bl-label { color: #64748b; font-weight: 500; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em; }
    .balance-strip .bl-value { font-weight: 700; font-size: 1rem; color: #1e293b; }
    .balance-strip .text-green { color: #15803d; }
    .balance-strip .text-red   { color: #dc2626; }

    /* TO Table */
    .to-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .to-table thead th {
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.7rem 0.75rem;
        border-bottom: 2px solid #bfdbfe;
    }
    .to-table tbody td { padding: 0.5rem 0.5rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
    .to-table tbody tr:last-child td { border-bottom: none; }

    /* Row Number */
    .row-num {
        width: 28px; height: 28px;
        background: #eff6ff; color: #2563eb;
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem; font-weight: 700; flex-shrink: 0;
    }

    /* Add Row Button */
    .add-row-btn {
        border: 2px dashed #93c5fd;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 10px;
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        width: 100%;
        margin-top: 0.75rem;
        transition: all 0.2s;
        display: flex; align-items: center; justify-content: center; gap: 0.4rem;
    }
    .add-row-btn:hover { background: #dbeafe; border-color: #3b82f6; transform: translateY(-1px); }

    /* Total Box */
    .total-box {
        background: linear-gradient(135deg, #1e3a5f 0%, #1d4ed8 100%);
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        color: #fff;
    }
    .total-box .total-label { font-size: 0.82rem; opacity: 0.8; margin-bottom: 0.2rem; }
    .total-box .total-value { font-size: 2rem; font-weight: 800; letter-spacing: -0.02em; }

    /* Buttons */
    .btn-save {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff; border: none;
        border-radius: 10px; padding: 0.75rem 2rem;
        font-weight: 700; font-size: 0.95rem;
        cursor: pointer; width: 100%;
        box-shadow: 0 4px 12px rgba(37,99,235,0.35);
        transition: all 0.2s;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(37,99,235,0.4); }
    .btn-outline-link {
        color: #64748b; text-decoration: none; border: 1.5px solid #e2e8f0;
        border-radius: 10px; padding: 0.7rem 1.5rem;
        font-weight: 600; font-size: 0.875rem; width: 100%;
        display: flex; align-items: center; justify-content: center; gap: 0.4rem;
        transition: all 0.2s; background: #fff;
    }
    .btn-outline-link:hover { background: #f8fafc; border-color: #cbd5e1; }

    .btn-remove-row { border: none; background: none; color: #dc2626; cursor: pointer; padding: 0.3rem; border-radius: 6px; transition: background 0.15s; }
    .btn-remove-row:hover { background: #fee2e2; }

    /* Loading spinner inside select */
    .select-loading { color: #94a3b8; font-style: italic; }

    /* Alert */
    .rv-alert { border-radius: 10px; padding: 0.85rem 1.2rem; font-size: 0.875rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
    .rv-alert.success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
    .rv-alert.error   { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

    /* Responsive */
    @media (max-width: 768px) {
        .rv-header { flex-direction: column; gap: 0.75rem; text-align: center; }
        .to-table thead th, .to-table tbody td { font-size: 0.75rem; padding: 0.4rem; }
    }

    /* Select2 UI Match with .form-select */
    .rv-page .select2-container {
        width: 100% !important;
    }
    .rv-page .select2-container--default .select2-selection--single {
        height: 39px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        background-color: #fff;
        display: flex;
        align-items: center;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .rv-page .select2-container--default.select2-container--open .select2-selection--single,
    .rv-page .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        outline: none;
    }
    .rv-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b;
        font-size: 0.875rem;
        line-height: normal;
        padding-left: 0.75rem;
        padding-right: 2rem;
    }
    .rv-page .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #64748b;
    }
    .rv-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 37px;
        right: 6px;
    }
    .select2-dropdown {
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }
    .select2-search--dropdown {
        padding: 0.5rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .select2-search--dropdown .select2-search__field {
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        padding: 0.45rem 0.65rem;
        font-size: 0.85rem;
        outline: none;
    }
    .select2-search--dropdown .select2-search__field:focus {
        border-color: #2563eb;
    }
    .select2-results__option {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
</style>

<div class="rv-page">
    <div class="container-fluid" style="max-width: 1200px;">

        {{-- Header --}}
        <div class="rv-header">
            <div>
                <h3><i class="bi bi-receipt-cutoff me-2"></i>Receipt Voucher</h3>
                <p>Record payments received from customers, vendors or other accounts</p>
            </div>
            <div class="rv-badge">{{ $nextRvid }}</div>
        </div>

        @if(session('success'))
            <div class="rv-alert success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rv-alert error"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
        @endif

        <form action="{{ route('recepit.vochers.store') }}" method="POST" id="receiptForm">
            @csrf
            <input type="hidden" name="rvid" value="{{ $nextRvid }}">

            @if(($receiptVoucherMode ?? 'standard') === 'single_table')
                {{-- ─── SINGLE TABLE MODE: VOUCHER INFORMATION ─── --}}
                <div class="rv-card">
                    <div class="rv-card-header gray d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-calendar3"></i> Voucher Information
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1 rounded" style="font-size: 0.75rem;">
                            <i class="bi bi-table me-1"></i> Single Table Mode
                        </span>
                    </div>
                    <div class="rv-card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Receipt Date <span class="text-danger">*</span></label>
                                <input type="date" name="receipt_date" class="form-control" value="{{ now()->toDateString() }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Reference # / Cheque #</label>
                                <input type="text" name="voucher_ref" id="singleVoucherRef" class="form-control" placeholder="e.g. Cheque / Slip #">
                            </div>
                            <div class="col-md-{{ $isSuperAdmin ? '3' : '6' }}">
                                <label class="form-label">Voucher Remarks / Narration</label>
                                <input type="text" name="remarks" id="singleRemarks" class="form-control" placeholder="e.g. Payment received for Invoice INV-0023...">
                            </div>
                            @if($isSuperAdmin)
                            <div class="col-md-3">
                                <label class="form-label">Branch <span class="text-danger">*</span></label>
                                <select name="branch_id" id="branch_id" class="form-select" required>
                                    <option value="">— Select Branch —</option>
                                    @foreach ($Branch as $b)
                                        <option value="{{ $b->id }}" {{ $currentBranch == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @else
                            <input type="hidden" name="branch_id" id="branch_id" value="{{ $currentBranch }}">
                            @endif
                            <input type="hidden" name="entry_date" value="{{ now()->toDateString() }}">
                        </div>
                    </div>
                </div>

                {{-- ─── SINGLE TABLE MODE: CUSTOMER & DEPOSIT TABLE ─── --}}
                <div class="rv-card">
                    <div class="rv-card-header blue d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-receipt"></i> Customer Receipt & Deposit Accounts
                        </div>
                        <span style="font-weight: 400; font-size: 0.78rem; opacity: 0.8;">Customer payment & deposit account in single row</span>
                    </div>
                    <div class="rv-card-body" style="padding: 1rem;">
                        <div class="table-responsive">
                            <table class="to-table" id="singleTable">
                                <thead>
                                    <tr>
                                        <th style="width:3%">#</th>
                                        <th style="width:28%">Customer</th>
                                        <th style="width:16%">Current Balance</th>
                                        <th style="width:20%">Account Head</th>
                                        <th style="width:20%">Account Name</th>
                                        <th style="width:10%">Amount (Rs.)</th>
                                        <th style="width:3%"></th>
                                    </tr>
                                </thead>
                                <tbody id="singleRows">
                                    <tr class="single-row">
                                        <td><div class="row-num single-row-num">1</div></td>
                                        <td>
                                            <input type="hidden" name="party_type[]" value="customer">
                                            <input type="hidden" name="party_tel[]" class="singlePartyTel" value="">
                                            <input type="hidden" name="narration_id[]" value="">
                                            <input type="hidden" name="reference_no[]" class="singleRowRef" value="">
                                            <select name="party_id[]" class="form-select singlePartySelect" onchange="onSingleCustomerChange(this)" required>
                                                <option value="">Loading customers...</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control singlePartyBal text-end" readonly placeholder="0.00" style="font-weight: 600; color: #1e293b; background: #f8fafc;">
                                        </td>
                                        <td>
                                            <select name="row_account_head[]" class="form-select singleAccountHead" required>
                                                <option value="">— Select Head —</option>
                                                @foreach ($AccountHeads as $head)
                                                    <option value="{{ $head->id }}">{{ $head->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="row_account_id[]" class="form-select singleAccountSub" required>
                                                <option value="">— Select Account —</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="amount[]" step="0.01" min="0" class="form-control singleAmount" placeholder="0.00" required>
                                            <input type="hidden" name="party_amount[]" class="singlePartyAmount" value="0">
                                        </td>
                                        <td>
                                            <button type="button" class="btn-remove-row removeSingleRow" title="Remove row">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr style="background: #f8fafc; font-weight: 600;">
                                        <td colspan="5" class="text-end" style="padding: 0.6rem 1rem;">Total Received Amount:</td>
                                        <td style="padding: 0.6rem;">
                                            <span id="singleTotalDisplay" style="color: #2563eb; font-size: 1.05rem; font-weight: 700;">Rs. 0.00</span>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <button type="button" class="add-row-btn mt-2" id="addSingleRowBtn">
                            <i class="bi bi-plus-lg"></i> Add Another Row
                        </button>
                    </div>
                </div>
            @else
            {{-- ─── VOUCHER META ─── --}}
            <div class="rv-card">
                <div class="rv-card-header gray">
                    <i class="bi bi-calendar3"></i> Voucher Information
                </div>
                <div class="rv-card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Receipt Date <span class="text-danger">*</span></label>
                            <input type="date" name="receipt_date" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Entry Date</label>
                            <input type="date" name="entry_date" class="form-control" value="{{ now()->toDateString() }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Voucher Remarks</label>
                            <input type="text" name="remarks" class="form-control" placeholder="e.g. Payment received for Invoice INV-0023...">
                        </div>
                        @if($isSuperAdmin)
                        <div class="col-md-3">
                            <label class="form-label">Branch <span class="text-danger">*</span></label>
                            <select name="branch_id" id="branch_id" class="form-select" required>
                                <option value="">— Select Branch —</option>
                                @foreach ($Branch as $b)
                                    <option value="{{ $b->id }}" {{ $currentBranch == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <input type="hidden" name="branch_id" id="branch_id" value="{{ $currentBranch }}">
                        @endif
                    </div>
                </div>
            </div>

            {{-- ─── FROM (Received From Party) ─── --}}
            <div class="rv-card">
                <div class="rv-card-header green">
                    <i class="bi bi-box-arrow-in-right"></i> FROM &mdash; Received From Party
                    <span style="font-weight: 400; font-size: 0.78rem; margin-left: auto; opacity: 0.8;">Select party/customers paying into accounts</span>
                </div>
                <div class="rv-card-body" style="padding: 1rem;">
                    <div class="table-responsive">
                        <table class="to-table" id="partyTable">
                            <thead>
                                <tr>
                                    <th style="width:3%">#</th>
                                    <th style="width:20%">Type</th>
                                    <th style="width:30%">Party / Customer Name</th>
                                    <th style="width:16%">Mobile / Code</th>
                                    <th style="width:14%">Current Balance</th>
                                    <th style="width:14%">Received Amount (Rs.)</th>
                                    <th style="width:3%"></th>
                                </tr>
                            </thead>
                            <tbody id="partyRows">
                                <tr class="party-row">
                                    <td><div class="row-num party-row-num">1</div></td>
                                    <td>
                                        <select name="party_type[]" class="form-select partyTypeSelect" required>
                                            <option value="">— Select Type —</option>
                                            @foreach ($AccountHeads as $head)
                                                <option value="{{ $head->id }}" data-kind="account">{{ $head->name }}</option>
                                            @endforeach
                                            <option value="customer" data-kind="party" selected>Customer</option>
                                            <option value="vendor" data-kind="party">Vendor</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="party_id[]" class="form-select partySelect" required>
                                            <option value="">Loading customers...</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="party_tel[]" class="form-control partyTel" readonly placeholder="Auto-filled">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control partyBal text-end" readonly placeholder="0.00">
                                    </td>
                                    <td>
                                        <input type="number" name="party_amount[]" step="0.01" min="0" class="form-control partyAmount" placeholder="0.00" required>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-remove-row removePartyRow" title="Remove party">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr style="background: #f8fafc; font-weight: 600;">
                                    <td colspan="5" class="text-end" style="padding: 0.6rem 1rem;">Total Party Received:</td>
                                    <td style="padding: 0.6rem;">
                                        <span id="partyTotalDisplay" style="color: #15803d; font-size: 1rem; font-weight: 700;">Rs. 0.00</span>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <button type="button" class="add-row-btn mt-2" id="addPartyRowBtn">
                        <i class="bi bi-plus-lg"></i> Add Another Customer / Party Row
                    </button>
                </div>
            </div>

            {{-- ─── TO (Received Into Accounts) ─── --}}
            <div class="rv-card">
                <div class="rv-card-header blue">
                    <i class="bi bi-bank"></i> TO &mdash; Received Into Accounts
                    <span style="font-weight: 400; font-size: 0.78rem; margin-left: auto; opacity: 0.8;">You can split the amount into multiple accounts</span>
                </div>
                <div class="rv-card-body" style="padding: 1rem;">
                    <div class="table-responsive">
                        <table class="to-table" id="voucherTable">
                            <thead>
                                <tr>
                                    <th style="width:3%">#</th>
                                    <th style="width:24%">Narration</th>
                                    <th style="width:14%">Reference #</th>
                                    <th style="width:22%">Account Head</th>
                                    <th style="width:24%">Account Name</th>
                                    <th style="width:10%">Amount (Rs.)</th>
                                    <th style="width:3%"></th>
                                </tr>
                            </thead>
                            <tbody id="voucherRows">
                                {{-- Row 1 (default) --}}
                                <tr class="voucher-row">
                                    <td><div class="row-num">1</div></td>
                                    <td>
                                        <div class="d-flex flex-nowrap gap-1">
                                            <select name="narration_id[]" class="form-select narrationSelect" required>
                                                <option value="">— Select Narration —</option>
                                                @foreach ($narrations as $id => $name)
                                                    <option value="{{ $id }}">{{ $name }}</option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-outline-primary addNarrationBtn" type="button" title="Create New Narration" style="flex-shrink: 0;">
                                                <i class="bi bi-plus-lg"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td><input name="reference_no[]" type="text" class="form-control" placeholder="Ref / Cheque #"></td>
                                    <td>
                                        <select name="row_account_head[]" class="form-select rowAccountHead">
                                            <option value="">— Select Head —</option>
                                            @foreach ($AccountHeads as $head)
                                                <option value="{{ $head->id }}">{{ $head->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <select name="row_account_id[]" class="form-select rowAccountSub" required>
                                            <option value="">— Select Account —</option>
                                        </select>
                                    </td>
                                    <td><input name="amount[]" type="number" step="0.01" min="0" class="form-control amount" placeholder="0.00" required></td>
                                    <td>
                                        <button type="button" class="btn-remove-row removeRow" title="Remove row">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="add-row-btn" id="addRowBtn">
                        <i class="bi bi-plus-lg"></i> Add Another Account Row
                    </button>
                </div>
            </div>
            @endif

            {{-- ─── FOOTER: Tips + Total + Actions ─── --}}
            <div class="row g-3">
                <div class="col-md-7">
                    <div class="rv-card">
                        <div class="rv-card-header gray"><i class="bi bi-lightbulb"></i> Quick Tips</div>
                        <div class="rv-card-body" style="padding: 1rem 1.5rem;">
                            <ul style="margin: 0; padding-left: 1.25rem; color: #64748b; font-size: 0.82rem; line-height: 1.8;">
                                <li>Select the <strong>Party Type</strong> first — the party list below will update automatically.</li>
                                <li>A receipt from a <strong>Customer</strong> reduces their outstanding balance in the ledger.</li>
                                <li>You can receive into <strong>multiple accounts</strong> (e.g. part Cash, part Bank).</li>
                                <li>New narrations typed here are <strong>saved for future use</strong>.</li>
                                <li>Total of all rows must be <strong>greater than zero</strong> to save.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="total-box mb-3">
                        <div class="total-label"><i class="bi bi-cash-stack me-1"></i> Total Received Amount</div>
                        <div class="total-value">Rs. <span id="totalAmountDisplay">0.00</span></div>
                        <input type="hidden" name="total_amount" id="totalAmount" value="0">
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <button type="submit" class="btn-save">
                            <i class="bi bi-check2-all"></i> Confirm &amp; Save Voucher
                        </button>
                        <a href="{{ route('all-recepit-vochers') }}" class="btn-outline-link">
                            <i class="bi bi-list-ul"></i> View All Receipts
                        </a>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection

@section('js')
<script>
var cachedCustomers = null;

window.formatNum = function(n) {
    return parseFloat(n || 0).toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};
var formatNum = window.formatNum;

function onSingleCustomerChange(elem) {
    var $select = $(elem);
    var $row = $select.closest('.single-row');
    var custId = $select.val();

    if (!custId) {
        $row.find('.singlePartyBal').val('0.00');
        $row.find('.singlePartyTel').val('');
        return;
    }

    // 1. Direct option attributes (instant 0ms)
    var opt = elem.options ? elem.options[elem.selectedIndex] : null;
    var bal = null;
    var mob = '';
    if (opt) {
        var optBal = opt.getAttribute('data-bal');
        if (optBal !== null && optBal !== undefined && optBal !== '') {
            bal = parseFloat(optBal);
        }
        mob = opt.getAttribute('data-mobile') || '';
    }

    // 2. Cached customers lookup
    if ((bal === null || isNaN(bal)) && cachedCustomers && cachedCustomers.length) {
        var found = cachedCustomers.find(function (c) { return String(c.id) === String(custId); });
        if (found) {
            bal = parseFloat(found.closing_balance || 0);
            if (!mob) mob = found.mobile || '';
        }
    }

    if (bal !== null && !isNaN(bal)) {
        $row.find('.singlePartyBal').val(formatNum(bal));
        $row.find('.singlePartyTel').val(mob);
    }

    // 3. Live server balance fetch (Primary: get-opening-balance, Secondary: get-customer)
    var balanceUrl = '{{ url("get-opening-balance/customer") }}/' + custId;
    $.getJSON(balanceUrl, function (res) {
        if (res && (res.closing_balance !== undefined || res.balance !== undefined)) {
            var liveBal = res.closing_balance !== undefined ? parseFloat(res.closing_balance) : parseFloat(res.balance);
            $row.find('.singlePartyBal').val(formatNum(liveBal));
        }
    }).fail(function () {
        $.getJSON('/get-customer/' + custId, function (res2) {
            if (res2 && (res2.closing_balance !== undefined || res2.previous_balance !== undefined)) {
                var liveBal2 = res2.closing_balance !== undefined ? parseFloat(res2.closing_balance) : parseFloat(res2.previous_balance);
                $row.find('.singlePartyBal').val(formatNum(liveBal2));
                if (res2.mobile && !$row.find('.singlePartyTel').val()) {
                    $row.find('.singlePartyTel').val(res2.mobile);
                }
            }
        });
    });
}

$(document).ready(function () {
    var formatNum = window.formatNum;
    var isSingleMode = {{ ($receiptVoucherMode ?? 'standard') === 'single_table' ? 'true' : 'false' }};

    function initPartySelect2($select, placeholderText) {
        if (!$.fn.select2) return;
        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }
        $select.select2({
            width: '100%',
            placeholder: placeholderText || '— Select Customer —'
        });
    }

    $(document).on('select2:open', function () {
        setTimeout(function () {
            var searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) searchField.focus();
        }, 0);
    });

    if (isSingleMode) {
        // ═══════════════════════════════════════════════════════════════════════
        // SINGLE TABLE MODE JAVASCRIPT
        // ═══════════════════════════════════════════════════════════════════════

        function loadCustomersForSelect($select, selectedId) {
            var branchId = $('#branch_id').val() || '';
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            $select.html('<option value="" class="select-loading">Loading customers...</option>');

            if (cachedCustomers !== null) {
                renderCustomerOptions($select, cachedCustomers, selectedId);
                return;
            }

            $.getJSON('{{ route("receipt.party.list") }}', { type: 'customer', branch_id: branchId }, function (data) {
                cachedCustomers = data || [];
                renderCustomerOptions($select, cachedCustomers, selectedId);
            }).fail(function () {
                $select.html('<option value="">Error loading customers</option>');
            });
        }

        function renderCustomerOptions($select, data, selectedId) {
            var html = '<option value="">— Select Customer —</option>';
            data.forEach(function (c) {
                var mobileTxt = c.mobile ? ' (' + c.mobile + ')' : '';
                html += '<option value="' + c.id + '" data-bal="' + (c.closing_balance || 0) + '" data-mobile="' + (c.mobile || '') + '">'
                     + c.text + mobileTxt + '</option>';
            });
            $select.html(html);
            if (selectedId) {
                $select.val(selectedId);
            }
            initPartySelect2($select, '— Select Customer —');
            $select.trigger('change');
        }

        // Initialize first row
        $('.singlePartySelect').each(function () {
            loadCustomersForSelect($(this));
        });

        // Customer select change -> update balance & mobile
        $(document).on('change', '.singlePartySelect', function () {
            onSingleCustomerChange(this);
        });

        // Account Head change -> load sub-accounts
        $(document).on('change', '.singleAccountHead', function () {
            var headId = $(this).val();
            var branchId = $('#branch_id').val() || '';
            var $sub = $(this).closest('.single-row').find('.singleAccountSub');
            $sub.html('<option value="" class="select-loading">Loading...</option>');

            if (!headId) {
                $sub.html('<option value="">— Select Account —</option>');
                return;
            }

            $.getJSON('{{ url("get-accounts-by-head") }}/' + headId, { branch_id: branchId }, function (res) {
                var html = '<option value="">— Select Account —</option>';
                (res || []).forEach(function (acc) {
                    html += '<option value="' + acc.id + '">' + acc.title + '</option>';
                });
                $sub.html(html);
            }).fail(function () {
                $sub.html('<option value="">Error loading</option>');
            });
        });

        // Amount input -> sync party amount & recalculate total
        $(document).on('input keyup change paste blur', '.singleAmount', function () {
            var val = parseFloat($(this).val()) || 0;
            $(this).closest('.single-row').find('.singlePartyAmount').val(val > 0 ? val.toFixed(2) : '0');
            calculateSingleTotal();
        });

        function calculateSingleTotal() {
            var total = 0;
            $('.singleAmount').each(function () {
                var val = parseFloat($(this).val()) || 0;
                total += val;
                $(this).closest('.single-row').find('.singlePartyAmount').val(val > 0 ? val.toFixed(2) : '0');
            });
            $('#totalAmount').val(total.toFixed(2));
            $('#totalAmountDisplay').text(formatNum(total));
            $('#singleTotalDisplay').text('Rs. ' + formatNum(total));
        }

        // Sync reference number
        $(document).on('input', '#singleVoucherRef', function () {
            var ref = $(this).val();
            $('.singleRowRef').val(ref);
        });

        // Add row
        $('#addSingleRowBtn').on('click', function () {
            var rowCount = $('.single-row').length + 1;
            var headOptions = '';
            @foreach ($AccountHeads as $head)
                headOptions += '<option value="{{ $head->id }}">{{ $head->name }}</option>';
            @endforeach

            var currentRef = $('#singleVoucherRef').val() || '';

            var $newRow = $(`
                <tr class="single-row">
                    <td><div class="row-num single-row-num">${rowCount}</div></td>
                    <td>
                        <input type="hidden" name="party_type[]" value="customer">
                        <input type="hidden" name="party_tel[]" class="singlePartyTel" value="">
                        <input type="hidden" name="narration_id[]" value="">
                        <input type="hidden" name="reference_no[]" class="singleRowRef" value="${currentRef}">
                        <select name="party_id[]" class="form-select singlePartySelect" onchange="onSingleCustomerChange(this)" required>
                            <option value="">Loading customers...</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" class="form-control singlePartyBal text-end" readonly placeholder="0.00" style="font-weight: 600; color: #1e293b; background: #f8fafc;">
                    </td>
                    <td>
                        <select name="row_account_head[]" class="form-select singleAccountHead" required>
                            <option value="">— Select Head —</option>
                            ${headOptions}
                        </select>
                    </td>
                    <td>
                        <select name="row_account_id[]" class="form-select singleAccountSub" required>
                            <option value="">— Select Account —</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="amount[]" step="0.01" min="0" class="form-control singleAmount" placeholder="0.00" required>
                        <input type="hidden" name="party_amount[]" class="singlePartyAmount" value="0">
                    </td>
                    <td>
                        <button type="button" class="btn-remove-row removeSingleRow" title="Remove row">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>
            `);

            $('#singleRows').append($newRow);
            renumberSingleRows();
            loadCustomersForSelect($newRow.find('.singlePartySelect'));
        });

        // Remove row
        $(document).on('click', '.removeSingleRow', function () {
            if ($('.single-row').length > 1) {
                $(this).closest('tr').remove();
                renumberSingleRows();
                calculateSingleTotal();
            } else {
                alert('At least one row is required.');
            }
        });

        function renumberSingleRows() {
            $('.single-row').each(function (i) {
                $(this).find('.single-row-num').text(i + 1);
            });
        }

        // Branch change -> reload customers and accounts
        $('#branch_id').on('change', function () {
            cachedCustomers = null;
            $('.singlePartySelect').each(function () {
                var cur = $(this).val();
                loadCustomersForSelect($(this), cur);
            });
            $('.singleAccountHead').trigger('change');
        });

        // Single form submit validation
        $('#receiptForm').on('submit', function () {
            var total = 0;
            var refVal = $('#singleVoucherRef').val() || '';
            $('.singleRowRef').val(refVal);

            $('.singleAmount').each(function () {
                var val = parseFloat($(this).val()) || 0;
                total += val;
                $(this).closest('.single-row').find('.singlePartyAmount').val(val.toFixed(2));
            });

            if (total <= 0) {
                alert('Please enter a valid received amount greater than zero.');
                return false;
            }

            $('#totalAmount').val(total.toFixed(2));
            return true;
        });

        calculateSingleTotal();

    } else {
        // ═══════════════════════════════════════════════════════════════════════
        // STANDARD DUAL TABLE JAVASCRIPT (ORIGINAL UNTOUCHED)
        // ═══════════════════════════════════════════════════════════════════════

    // ─── NARRATION TOGGLE ───────────────────────────────────────────────────
    $(document).on('change', '.narrationSelect', function () {
        var $input = $(this).siblings('.narrationInput');
        if ($(this).val() === '') {
            $input.show().attr('required', true).focus();
        } else {
            $input.hide().removeAttr('required').val('');
        }
    });

    // ─── PARTY AJAX LOADER FUNCTION ─────────────────────────────────────────
    function loadPartiesForRow($row, defaultId) {
        var $typeSelect  = $row.find('.partyTypeSelect');
        var $partySelect = $row.find('.partySelect');
        var type         = $typeSelect.val();
        var kind         = $typeSelect.find(':selected').data('kind');
        var branchId     = $('#branch_id').val() || '';

        if ($partySelect.hasClass('select2-hidden-accessible')) {
            $partySelect.select2('destroy');
        }
        $partySelect.html('<option value="" class="select-loading">Loading...</option>');

        if (!type) {
            $partySelect.html('<option value="">— Select Type First —</option>');
            initPartySelect2($partySelect, '— Select Type First —');
            $row.find('.partyTel').val('');
            $row.find('.partyBal').val('');
            return;
        }

        if (kind === 'party') {
            var placeholder = '— Select ' + (type === 'vendor' ? 'Vendor' : 'Customer') + ' —';
            $.getJSON('{{ route("receipt.party.list") }}', { type: type, branch_id: branchId }, function (data) {
                var html = '<option value="">' + placeholder + '</option>';
                data.forEach(function (item) {
                    html += '<option value="' + item.id + '" '
                        + 'data-bal="' + (item.closing_balance || 0) + '" '
                        + 'data-mobile="' + (item.mobile || '') + '">'
                        + item.text + '</option>';
                });
                $partySelect.html(html);

                if (defaultId) {
                    $partySelect.val(defaultId);
                }
                initPartySelect2($partySelect, placeholder);
                $partySelect.trigger('change');
            }).fail(function () {
                $partySelect.html('<option value="">Error loading data</option>');
            });
        } else if (kind === 'account') {
            $.getJSON('{{ url("get-accounts-by-head") }}/' + type, { branch_id: branchId }, function (data) {
                var html = '<option value="">— Select Account —</option>';
                data.forEach(function (acc) {
                    html += '<option value="' + acc.id + '" '
                        + 'data-bal="' + (acc.closing_balance !== undefined ? acc.closing_balance : (acc.opening_balance || 0)) + '" '
                        + 'data-mobile="' + (acc.account_code || '') + '">'
                        + acc.title + ' (' + (acc.account_code || '') + ')</option>';
                });
                $partySelect.html(html);

                if (defaultId) {
                    $partySelect.val(defaultId);
                }
                initPartySelect2($partySelect, '— Select Account —');
                $partySelect.trigger('change');
            }).fail(function () {
                $partySelect.html('<option value="">Error loading accounts</option>');
            });
        }
    }

    // ─── PARTY TYPE CHANGE ───────────────────────────────────────────────────
    $(document).on('change', '.partyTypeSelect', function () {
        var $row = $(this).closest('.party-row');
        loadPartiesForRow($row);
    });

    // ─── PARTY SELECT CHANGE ─────────────────────────────────────────────────
    $(document).on('change', '.partySelect', function () {
        var $row = $(this).closest('.party-row');
        var $opt = $(this).find(':selected');
        var optElem = this.options ? this.options[this.selectedIndex] : null;
        var bal  = parseFloat($opt.attr('data-bal') || $opt.data('bal') || (optElem ? optElem.getAttribute('data-bal') : 0)) || 0;
        var mob  = $opt.attr('data-mobile') || $opt.data('mobile') || (optElem ? optElem.getAttribute('data-mobile') : '') || '';

        $row.find('.partyTel').val(mob);
        $row.find('.partyBal').val(formatNum(bal));

        var pId = $(this).val();
        var pType = $row.find('.partyTypeSelect').val() || 'customer';
        if (pId && (pType === 'customer' || pType === 'vendor')) {
            $.getJSON('{{ url("get-opening-balance") }}/' + pType + '/' + pId, function (res) {
                if (res && (res.closing_balance !== undefined || res.balance !== undefined)) {
                    var realBal = res.closing_balance !== undefined ? parseFloat(res.closing_balance) : parseFloat(res.balance);
                    $row.find('.partyBal').val(formatNum(realBal));
                }
            });
        }
    });

    // Branch change → reload all parties and account subs
    $('#branch_id').on('change', function () {
        $('.party-row').each(function () {
            var $row = $(this);
            var currentVal = $row.find('.partySelect').val();
            loadPartiesForRow($row, currentVal);
        });
        $('.rowAccountHead').trigger('change');
    });

    // Load initial party row on ready
    $('.party-row').each(function () {
        loadPartiesForRow($(this));
    });

    // ─── ADD PARTY ROW ───────────────────────────────────────────────────────
    $('#addPartyRowBtn').on('click', function () {
        var rowCount = $('.party-row').length + 1;
        var headOptions = '';
        @foreach ($AccountHeads as $head)
            headOptions += '<option value="{{ $head->id }}" data-kind="account">{{ $head->name }}</option>';
        @endforeach

        var $newPartyRow = $(`
            <tr class="party-row">
                <td><div class="row-num party-row-num">${rowCount}</div></td>
                <td>
                    <select name="party_type[]" class="form-select partyTypeSelect" required>
                        <option value="">— Select Type —</option>
                        ${headOptions}
                        <option value="customer" data-kind="party" selected>Customer</option>
                        <option value="vendor" data-kind="party">Vendor</option>
                    </select>
                </td>
                <td>
                    <select name="party_id[]" class="form-select partySelect" required>
                        <option value="">Loading...</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="party_tel[]" class="form-control partyTel" readonly placeholder="Auto-filled">
                </td>
                <td>
                    <input type="text" class="form-control partyBal text-end" readonly placeholder="0.00">
                </td>
                <td>
                    <input type="number" name="party_amount[]" step="0.01" min="0" class="form-control partyAmount" placeholder="0.00" required>
                </td>
                <td>
                    <button type="button" class="btn-remove-row removePartyRow" title="Remove party">
                        <i class="bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
        `);

        $('#partyRows').append($newPartyRow);
        renumberPartyRows();
        loadPartiesForRow($newPartyRow);
    });

    // ─── REMOVE PARTY ROW ────────────────────────────────────────────────────
    $(document).on('click', '.removePartyRow', function () {
        if ($('.party-row').length > 1) {
            $(this).closest('tr').remove();
            renumberPartyRows();
            calculatePartyTotal();
        } else {
            alert('At least one party row is required.');
        }
    });

    function renumberPartyRows() {
        $('.party-row').each(function (i) {
            $(this).find('.party-row-num').text(i + 1);
        });
    }

    // ─── ACCOUNT HEAD CHANGE → LOAD SUB-ACCOUNTS ────────────────────────────
    $(document).on('change', '.rowAccountHead', function () {
        var headId     = $(this).val();
        var branchId   = $('#branch_id').val() || '';
        var $subSelect = $(this).closest('tr').find('.rowAccountSub');

        $subSelect.html('<option value="" class="select-loading">Loading...</option>');

        if (!headId) {
            $subSelect.html('<option value="">— Select Account —</option>');
            return;
        }

        $.getJSON('{{ url("get-accounts-by-head") }}/' + headId, { branch_id: branchId }, function (res) {
            var html = '<option value="">— Select Account —</option>';
            res.forEach(function (acc) {
                html += '<option value="' + acc.id + '">' + acc.title + '</option>';
            });
            $subSelect.html(html);
        }).fail(function () {
            $subSelect.html('<option value="">Error loading</option>');
        });
    });

    // ─── AMOUNT CALCULATIONS & AUTO-SYNC ─────────────────────────────────────
    $(document).on('input', '.partyAmount', function () {
        calculatePartyTotal();
    });

    $(document).on('input', '.amount', function () {
        calculateTotal();
    });

    function calculatePartyTotal() {
        var partyTotal = 0;
        $('.partyAmount').each(function () {
            partyTotal += parseFloat($(this).val()) || 0;
        });
        $('#partyTotalDisplay').text('Rs. ' + formatNum(partyTotal));

        // If only 1 account row exists, auto-sync its amount
        if ($('#voucherRows .voucher-row').length === 1) {
            $('#voucherRows .voucher-row:first .amount').val(partyTotal > 0 ? partyTotal.toFixed(2) : '');
            calculateTotal();
        }
    }

    function calculateTotal() {
        var total = 0;
        $('.amount').each(function () {
            total += parseFloat($(this).val()) || 0;
        });
        $('#totalAmount').val(total.toFixed(2));
        $('#totalAmountDisplay').text(formatNum(total));
    }

    // ─── ADD ACCOUNT ROW ─────────────────────────────────────────────────────
    $('#addRowBtn').on('click', function () {
        var rowCount = $('.voucher-row').length + 1;
        var narrationOptions = '';
        @foreach ($narrations as $id => $name)
            narrationOptions += '<option value="{{ $id }}">{{ $name }}</option>';
        @endforeach

        var accountHeadOptions = '';
        @foreach ($AccountHeads as $head)
            accountHeadOptions += '<option value="{{ $head->id }}">{{ $head->name }}</option>';
        @endforeach

        var $newRow = $(`
            <tr class="voucher-row">
                <td><div class="row-num">${rowCount}</div></td>
                <td>
                    <div class="d-flex flex-nowrap gap-1">
                        <select name="narration_id[]" class="form-select narrationSelect" required>
                            <option value="">— Select Narration —</option>
                            ${narrationOptions}
                        </select>
                        <button class="btn btn-outline-primary addNarrationBtn" type="button" title="Create New Narration" style="flex-shrink: 0;">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                </td>
                <td><input name="reference_no[]" type="text" class="form-control" placeholder="Ref / Cheque #"></td>
                <td>
                    <select name="row_account_head[]" class="form-select rowAccountHead">
                        <option value="">— Select Head —</option>
                        ${accountHeadOptions}
                    </select>
                </td>
                <td>
                    <select name="row_account_id[]" class="form-select rowAccountSub" required>
                        <option value="">— Select Account —</option>
                    </select>
                </td>
                <td><input name="amount[]" type="number" step="0.01" min="0" class="form-control amount" placeholder="0.00" required></td>
                <td>
                    <button type="button" class="btn-remove-row removeRow" title="Remove row">
                        <i class="bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
        `);

        $('#voucherRows').append($newRow);
        renumberRows();
    });

    // ─── REMOVE ACCOUNT ROW ──────────────────────────────────────────────────
    $(document).on('click', '.removeRow', function () {
        if ($('.voucher-row').length > 1) {
            $(this).closest('tr').remove();
            renumberRows();
            calculateTotal();
        } else {
            alert('At least one account row is required.');
        }
    });

    function renumberRows() {
        $('.voucher-row').each(function (i) {
            $(this).find('.row-num').text(i + 1);
        });
    }

    // ─── FORM SUBMIT VALIDATION ──────────────────────────────────────────────
    $('#receiptForm').on('submit', function () {
        var partyTotal   = 0;
        var accountTotal = 0;

        $('.partyAmount').each(function () {
            partyTotal += parseFloat($(this).val()) || 0;
        });

        $('.amount').each(function () {
            accountTotal += parseFloat($(this).val()) || 0;
        });

        if (partyTotal <= 0) {
            alert('Please enter at least one valid party amount greater than zero.');
            return false;
        }

        if (accountTotal <= 0) {
            alert('Total account amount must be greater than zero.');
            return false;
        }

        if (Math.abs(partyTotal - accountTotal) > 0.01) {
            alert('Total Party Amount (Rs. ' + partyTotal.toFixed(2) + ') must match Total Account Amount (Rs. ' + accountTotal.toFixed(2) + '). Please balance both sides before saving.');
            return false;
        }

        return true;
    });

    // ─── AJAX NARRATION MODAL ────────────────────────────────────────────────
    var activeNarrationSelect = null;
    $(document).on('click', '.addNarrationBtn', function () {
        activeNarrationSelect = $(this).siblings('.narrationSelect');
        $('#new_narration_text').val('');
        $('#addNarrationModal').modal('show');
    });

    $('#addNarrationForm').on('submit', function (e) {
        e.preventDefault();
        var text = $('#new_narration_text').val();
        var $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: '{{ route("store.narration.ajax") }}',
            type: 'POST',
            data: {
                _token: $('input[name="_token"]').val() || '{{ csrf_token() }}',
                narration: text,
                expense_head: 'Receipts Voucher'
            },
            success: function (res) {
                if (res.success) {
                    var newOption = '<option value="' + res.id + '">' + res.text + '</option>';
                    $('.narrationSelect').append(newOption);
                    if (activeNarrationSelect) {
                        activeNarrationSelect.val(res.id).trigger('change');
                    }
                    $('#addNarrationModal').modal('hide');
                    $('#new_narration_text').val('');
                } else {
                    alert(res.message || 'Error adding narration');
                }
            },
            error: function (xhr) {
                if (xhr.status === 419) {
                    alert('Session expired. Please refresh the page (F5) and try again.');
                } else {
                    var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Server error while adding narration.';
                    alert(msg);
                }
            },
            complete: function () {
                $btn.prop('disabled', false).text('Save Narration');
            }
        });
    });

    } // end else (Standard Mode)

});
</script>

{{-- Add Narration Modal --}}
<div class="modal fade" id="addNarrationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="addNarrationForm">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Narration</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Narration Text <span class="text-danger">*</span></label>
                    <input type="text" id="new_narration_text" class="form-control" placeholder="Enter Narration Text" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Narration</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
