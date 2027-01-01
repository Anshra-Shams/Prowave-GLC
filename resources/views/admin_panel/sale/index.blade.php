{{-- @php --}}
    
{{-- // echo "<pre>";
//         print_r($sales); 
//     echo "</pre>"; --}}
{{-- @endphp --}}
@extends('admin_panel.layout.app')

@section('content')
<style>
    * {
        box-sizing: border-box;
    }

    #salesTable tbody tr:hover > * {
        background-color: #cfd8e3 !important;
        transition: background-color 0.15s ease-in-out;
    }

    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    .container-fluid {
        padding-left: 0;
        padding-right: 0;
        width: 100%;
        max-width: 100%;
    }

    .card {
        margin-left: 0;
        margin-right: 0;
        width: 100%;
    }

    .card-body {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table {
        width: 100%;
        margin-bottom: 0;
    }

    .table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f8f9fa;
        vertical-align: middle;
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
        white-space: nowrap;
        padding: 0.5rem;
    }

    .table-responsive {
        /* Default Bootstrap handles this, no relative needed */
    }

    .btn {
        font-size: 0.85rem;
        padding: 0.35rem 0.5rem;
    }

    .btn-sm {
        font-size: 0.75rem;
        padding: 0.25rem 0.4rem;
    }

    .card-header {
        padding: 1rem;
    }

    .card-header h5 {
        font-size: 1.1rem;
    }

    /* Button CSS for dropdown */
    .action-dropdown {
        border-radius: 12px;
        padding: 6px;
        min-width: 210px;
    }

    .action-dropdown .dropdown-item {
        padding: 9px 14px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.25s ease;
    }

    .action-dropdown .dropdown-item:hover {
        background: linear-gradient(90deg, #f8f9fa, #eef1f5);
        transform: translateX(4px);
    }

    /* Fix dropdown overflow - make sure it doesn't get hidden */
    .btn-group {
        position: relative;
    }

    .dropdown-menu {
        z-index: 10000 !important;
        max-height: 480px;
        overflow-y: auto;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }



    /* Higher z-index for card to sit above footer */
    .card {
        position: relative;
        z-index: 10;
    }

    .container-fluid {
        position: relative;
        z-index: 1;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .card {
            margin-top: 0.5rem;
        }

        .card-header {
            flex-direction: column;
            gap: 0.5rem;
        }

        .card-header h5 {
            font-size: 1rem;
        }

        .card-header > div {
            width: 100%;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .card-header .btn {
            flex: 1;
            min-width: 120px;
        }

        .table {
            font-size: 0.75rem;
        }

        .table thead th {
            font-size: 0.7rem;
            padding: 0.3rem;
        }

        .table td {
            font-size: 0.7rem;
            padding: 0.3rem;
        }

        .btn {
            font-size: 0.7rem;
            padding: 0.2rem 0.3rem;
        }

        .btn-sm {
            font-size: 0.65rem;
            padding: 0.15rem 0.25rem;
        }

        .action-dropdown {
            min-width: 180px;
        }
    }

    @media (max-width: 576px) {
        .table {
            font-size: 0.65rem;
        }

        .table thead th {
            font-size: 0.6rem;
            padding: 0.25rem;
        }

        .table td {
            font-size: 0.6rem;
            padding: 0.25rem;
        }

        .btn {
            font-size: 0.65rem;
            padding: 0.15rem 0.25rem;
        }

        .action-dropdown {
            min-width: 160px;
        }

        .action-dropdown .dropdown-item {
            padding: 6px 10px;
            font-size: 0.7rem;
        }
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 7mm 8mm;
        }
        .no-print, .card-header .btn, .card-header form, .card-header input, .card-header .btn-group,
        .main-footer, .footer, .rt_nav_header, .nav-bottom, .navbar, .header, .sidebar, .sidebar-menu, .header-area,
        .view-movement-btn, th:last-child, td:last-child {
            display: none !important;
        }
        body, .container-fluid, .card, .card-body {
            background: #fff !important;
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
            border: none !important;
            overflow: visible !important;
        }
        .table {
            font-size: 10px !important;
            border-collapse: collapse !important;
        }
        .table th, .table td {
            border: 1px solid #000 !important;
            padding: 4px 6px !important;
            white-space: normal !important;
            color: #000 !important;
        }
    }
</style>

<div class="container-fluid">
    <div class="card shadow-sm border-0 mt-3">
        @php
            $settings = $settings ?? \App\Models\SaleSetting::getSettings();
            $showRecvAcc = (bool)($settings->show_received_account ?? false);
            $showDelivQty = (bool)($settings->show_delivery_remaining_qty ?? true);
            $showPrintCol = (bool)($settings->show_print_column ?? true);
            $showTodayAllButtons = (bool)($settings->show_today_all_buttons ?? true);
        @endphp

        <div class="card-header bg-light text-dark d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
            <h5 class="mb-0">Sales Records</h5>
            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                @if($showTodayAllButtons)
                <div class="btn-group btn-group-sm" role="group" aria-label="Sale date filter">
                    <a href="{{ route('sale.index', array_filter(['branch_id' => request('branch_id')])) }}"
                       class="btn {{ ($filter ?? 'today') === 'today' ? 'btn-primary' : 'btn-outline-secondary' }}">Today</a>
                    <a href="{{ route('sale.index', array_filter(['filter' => 'all', 'branch_id' => request('branch_id')])) }}"
                       class="btn {{ ($filter ?? 'today') === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">All Sales</a>
                </div>
                @endif
                <form method="GET" action="{{ route('sale.index') }}" class="d-inline-flex align-items-center m-0" style="gap: 5px;">
                    @if(request()->filled('branch_id'))
                        <input type="hidden" name="branch_id" value="{{ request('branch_id') }}">
                    @endif
                    <input type="date" name="from_date" value="{{ $fromDate ?? '' }}"
                           class="form-control form-control-sm {{ !empty($fromDate) ? 'border-primary' : '' }}"
                           style="width: 128px; border-radius: 8px;" title="From Date">
                    <span class="text-muted small">to</span>
                    <input type="date" name="to_date" value="{{ $toDate ?? '' }}"
                           class="form-control form-control-sm {{ !empty($toDate) ? 'border-primary' : '' }}"
                           style="width: 128px; border-radius: 8px;" title="To Date">
                    <button type="submit" class="btn btn-outline-primary btn-sm">Filter</button>
                    <a href="{{ route('sale.index', array_filter(['branch_id' => request('branch_id')])) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </form>
                <form method="GET" action="{{ route('sale.index') }}" class="d-inline-flex align-items-center gap-1">
                    @if(request()->filled('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                    @if(request()->filled('branch_id'))
                        <input type="hidden" name="branch_id" value="{{ request('branch_id') }}">
                    @endif
                    @if(request()->filled('from_date'))
                        <input type="hidden" name="from_date" value="{{ request('from_date') }}">
                    @endif
                    @if(request()->filled('to_date'))
                        <input type="hidden" name="to_date" value="{{ request('to_date') }}">
                    @endif
                    <input type="text" name="search" id="invoiceSearch" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="🔍 Search Invoice No (Enter)..." style="width: 250px; border-radius: 8px;">
                </form>
                <button type="button" id="btnPrintSalesList" class="btn btn-dark btn-sm" title="Print Sales Records">
                    <i class="fas fa-print me-1"></i> Print
                </button>
                <a href="{{ route('sale.add') }}" class="btn btn-primary btn-sm">Add Sale</a>
                <a href="{{ url('bookings') }}" class="btn btn-primary btn-sm">All Sale Orders</a>
                <a href="{{ route('sale.returns.index') }}" class="btn btn-secondary btn-sm">Sale Returns</a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="salesTable">
                <thead>
                    <tr>
                        <th>#ID</th>
                        @if(Auth::check() && Auth::user()->hasRole('super admin'))
                        <th>branch</th>
                        @endif
                        <th>Invoice No</th>
                        <th>Sale Type / Status</th>
                        <th>Customer name</th>
                        {{-- <th>Quantity</th> --}}
                        <th>Booking / Total Amount</th>
                        <th>Discount</th>
                        <th>Advance / Paid</th>
                        @if($showRecvAcc)
                        <th>Received In Account</th>
                        @endif
                        <th>Balance Due</th>
                        @if($showDelivQty)
                        <th>Delivery / Remaining Qty</th>
                        @endif
                        @if($showPrintCol)
                        <th class="text-center" style="width: 65px; min-width: 65px;">Print</th>
                        @endif
                        {{-- <th>Receipt</th> --}}
                        <th>Date</th>
                        <th class="text-center" style="width: 90px;">Action</th>
                    </tr>
                </thead>
                <tbody>@foreach($sales as $sale)
@php
    $isBooking = !empty($sale->booking_id) || ($sale->booking && $sale->booking->id);
    $totalAmt = $sale->calc_total_amount ?? (float)($sale->total_net ?: ($sale->sub_total1 ?: 0));
    $advPaid = $sale->calc_advance_paid ?? ((float)($sale->receipt1 ?? 0) + (float)($sale->receipt2 ?? 0));
    $balDue = $sale->calc_balance_due ?? (($sale->party_type == 'credit') ? (float)$sale->total_balance : (float)$sale->total_net);
    $rem = $sale->total_remaining_qty ?? 0;
    $del = $sale->total_delivered_qty ?? 0;
    $ord = $sale->total_ordered_qty ?? 0;
    $rowDiscount = ($sale->saleItems && $sale->saleItems->count() > 0)
        ? (float)$sale->saleItems->sum('discount_amount')
        : (float)($sale->discount_amount ?? 0);
    $rowBranch = (Auth::check() && Auth::user()->hasRole('super admin'))
        ? ($sale->branch->name ?? optional($sale->customer->branch)->name ?? 'N/A')
        : '';
    $rowBookingRef = $isBooking
        ? ($sale->booking->invoice_no ?? ('BINV-' . str_pad($sale->booking_id, 4, '0', STR_PAD_LEFT)))
        : '';
    $rowCustomer = optional($sale->customer)->customer_name ?? $sale->sub_customer ?? 'N/A';
    $rowCustomerUr = trim((string)(optional($sale->customer)->customer_name_ur ?? ''));
    $rowDeliveryText = '';
    if ($showDelivQty) {
        if ($isBooking) {
            if ($rem <= 0 && $ord > 0) {
                $rowDeliveryText = 'Delivered (0 Rem)';
            } elseif ($del > 0) {
                $rowDeliveryText = 'Booking Partial (' . number_format($del) . '/' . number_format($ord) . ')';
            } else {
                $rowDeliveryText = 'Booking (' . number_format($rem) . ' Rem)';
            }
        } else {
            if ($rem <= 0) {
                $rowDeliveryText = 'Delivered (0 Rem)';
            } elseif ($del > 0) {
                $rowDeliveryText = 'Partial (' . number_format($del) . '/' . number_format($ord) . ')';
            } else {
                $rowDeliveryText = 'Pending (' . number_format($rem) . ' Rem)';
            }
        }
    }
@endphp
<tr class="sale-data-row"
    data-id="{{ $sale->id }}"
    data-branch="{{ $rowBranch }}"
    data-invoice="{{ $sale->invoice_no }}"
    data-booking-ref="{{ $rowBookingRef }}"
    data-type="{{ $isBooking ? 'Booking' : 'Direct' }}"
    data-party="{{ ucfirst($sale->party_type) }}"
    data-customer="{{ $rowCustomer }}"
    data-customer-ur="{{ $rowCustomerUr }}"
    data-total="{{ $totalAmt }}"
    data-discount="{{ $rowDiscount }}"
    data-paid="{{ $advPaid }}"
    data-account="{{ $sale->received_account_names ?? '' }}"
    data-balance="{{ $balDue }}"
    data-delivery="{{ $rowDeliveryText }}"
    data-date="{{ \Carbon\Carbon::parse($sale->created_at)->format('d-m-Y') }}">
    <td>{{ $sale->id }}</td>
    @if(Auth::check() && Auth::user()->hasRole('super admin'))
    <td>{{ $sale->branch->name ?? optional($sale->customer->branch)->name ?? 'N/A' }}</td>
    @endif
    <td>
        <span class="fw-bold">{{ $sale->invoice_no }}</span>
        @if($isBooking)
            <div class="mt-1">
                <span class="badge" style="background: #4f46e5; color: #fff; font-size: 0.68rem; font-weight: 500;" title="Converted from Booking Order">
                    <i class="fas fa-bookmark me-1"></i>{{ $sale->booking->invoice_no ?? ('BINV-' . str_pad($sale->booking_id, 4, '0', STR_PAD_LEFT)) }}
                </span>
            </div>
        @endif
    </td>
    <td>
        @if($isBooking)
            <span class="badge text-white py-1 px-2 mb-1 d-inline-block" style="background: #6366f1; font-size: 0.72rem; font-weight: 600;">
                <i class="fas fa-calendar-check me-1"></i>Booking
            </span>
            <div class="text-muted" style="font-size: 0.7rem;">{{ ucfirst($sale->party_type) }}</div>
        @else
            <span class="badge bg-light text-secondary border py-1 px-2 mb-1 d-inline-block" style="font-size: 0.72rem;">
                Direct
            </span>
            <div class="text-muted" style="font-size: 0.7rem;">{{ ucfirst($sale->party_type) }}</div>
        @endif
    </td>
    <!-- Customer Name: prefer linked customer, otherwise show sub_customer (walking) -->
    <td>{{ optional($sale->customer)->customer_name ?? $sale->sub_customer ?? 'N/A' }}</td>
    {{-- <td>{{ $sale->quantity ?? 0 }}</td> --}}
    <td>
        <span class="fw-semibold">{{ number_format($totalAmt, 2) }}</span>
        @if($isBooking)
            <small class="text-primary d-block" style="font-size: 0.68rem; font-weight: 600;">Booking Total</small>
        @endif
    </td>
    <td>
        @if($sale->saleItems && $sale->saleItems->count() > 0)
            @php
                $totalDiscountAmount = $sale->saleItems->sum('discount_amount');
                $avgDiscountPercent = $sale->saleItems->avg('discount_percent');
            @endphp
            @if($totalDiscountAmount > 0)
                <span class="text-danger fw-semibold">{{ number_format($totalDiscountAmount, 2) }}</span>
                @if($avgDiscountPercent > 0)
                    <small class="text-muted d-block" style="font-size: 0.68rem;">({{ number_format($avgDiscountPercent, 1) }}%)</small>
                @endif
            @else
                <span class="text-muted">—</span>
            @endif
        @else
            @if($sale->discount_amount > 0)
                <span class="text-danger fw-semibold">{{ number_format($sale->discount_amount, 2) }}</span>
                @if($sale->discount_percent > 0)
                    <small class="text-muted d-block" style="font-size: 0.68rem;">({{ number_format($sale->discount_percent, 1) }}%)</small>
                @endif
            @else
                <span class="text-muted">—</span>
            @endif
        @endif
    </td>
    <td>
        @if($advPaid > 0)
            @if($isBooking)
                <span class="badge text-white py-1 px-2" style="background: #059669; font-size: 0.75rem; font-weight: 600;">
                    <i class="fas fa-check-circle me-1"></i>Adv: {{ number_format($advPaid, 2) }}
                </span>
            @else
                <span class="text-success fw-semibold">{{ number_format($advPaid, 2) }}</span>
            @endif
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
    @if($showRecvAcc)
    <td>
        @if(!empty($sale->received_account_names))
            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.75rem; font-weight: 600;">
                <i class="fas fa-university text-primary me-1"></i>{{ $sale->received_account_names }}
            </span>
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
    @endif
    <td>
        @if($balDue > 0)
            <span class="fw-bold" style="color: #dc2626;">{{ number_format($balDue, 2) }}</span>
        @else
            <span class="badge bg-light text-success border border-success py-1 px-2" style="font-size: 0.72rem;">
                <i class="fas fa-check me-1"></i>Paid
            </span>
        @endif
    </td>
    @if($showDelivQty)
    <td>
        @if($isBooking)
            @if($rem <= 0 && $ord > 0)
                <span class="badge bg-success text-white py-1 px-2" style="font-size: 0.72rem; font-weight: 500;">
                    <i class="fas fa-check-double me-1"></i>Delivered (0 Rem)
                </span>
            @elseif($del > 0)
                <span class="badge text-white py-1 px-2 mb-1 d-inline-block" style="background: #4f46e5; font-size: 0.72rem; font-weight: 600;">
                    <i class="fas fa-truck-loading me-1"></i>Booking Partial ({{ number_format($rem) }} Rem)
                </span>
                <div class="text-muted" style="font-size: 0.68rem;">Delivered: {{ number_format($del) }} / {{ number_format($ord) }}</div>
            @else
                <span class="badge text-white py-1 px-2 mb-1 d-inline-block" style="background: #6366f1; font-size: 0.72rem; font-weight: 600;">
                    <i class="fas fa-calendar-check me-1"></i>Booking ({{ number_format($rem) }} Rem)
                </span>
                <div class="text-muted" style="font-size: 0.68rem;">Pending Delivery: {{ number_format($rem) }} / {{ number_format($ord) }}</div>
            @endif
        @else
            @if($rem <= 0)
                <span class="badge bg-success text-white py-1 px-2" style="font-size: 0.72rem; font-weight: 500;">
                    <i class="fas fa-check-circle me-1"></i>Delivered (0 Rem)
                </span>
            @elseif($del > 0)
                <span class="badge bg-secondary text-white py-1 px-2 mb-1 d-inline-block" style="font-size: 0.72rem; font-weight: 500;">
                    <i class="fas fa-truck-loading me-1"></i>Partial ({{ number_format($rem) }} Rem)
                </span>
                <div class="text-muted" style="font-size: 0.68rem;">Delivered: {{ number_format($del) }} / {{ number_format($ord) }}</div>
            @else
                <span class="badge bg-dark text-white py-1 px-2 mb-1 d-inline-block" style="font-size: 0.72rem; font-weight: 500;">
                    <i class="fas fa-clock me-1"></i>Pending ({{ number_format($rem) }} Rem)
                </span>
                <div class="text-muted" style="font-size: 0.68rem;">Total Qty: {{ number_format($ord) }}</div>
            @endif
        @endif
        <div>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none view-movement-btn mt-1" data-sale-id="{{ $sale->id }}" style="font-size: 0.72rem; color: #0d6efd; font-weight: 600;">
                <i class="fas fa-eye me-1"></i>View Details
            </button>
        </div>
    </td>
    @endif
    @if($showPrintCol)
    <td class="text-center align-middle" style="width: 65px; min-width: 65px;">
        <input type="checkbox" class="sale-print-checkbox" data-id="{{ $sale->id }}" {{ !empty($sale->is_printed) ? 'checked' : '' }} style="cursor: pointer; width: 17px; height: 17px; position: static; margin: 0; vertical-align: middle;">
    </td>
    @endif
    {{-- <td>{{ number_format($sale->receipt1 + $sale->receipt2, 2) }}</td> --}}
    <td>{{ \Carbon\Carbon::parse($sale->created_at)->format('d-m-Y') }}</td>
    <td class="text-center" style="white-space: nowrap; width: 90px;">
        @php
            $isConfirmed = !empty($sale->is_confirmed) 
                || !empty($sale->finalized_at) 
                || ($sale->booking && $sale->booking->is_finalized)
                || ($rem <= 0 && $ord > 0);
        @endphp

        <!-- CONSOLIDATED ACTIONS DROPDOWN -->
        <div class="dropdown btn-group">
            <button type="button" class="btn btn-sm btn-outline-dark dropdown-toggle d-inline-flex align-items-center justify-content-center gap-1" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.78rem; font-weight: 600; padding: 4px 12px; border-radius: 6px;">
                <i class="fas fa-ellipsis-v"></i> <span>More</span>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-lg action-dropdown">
                <!-- 1. Print / Invoice Options -->
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('sale.invoice', $sale->id) }}" target="_blank" title="View Thermal Invoice">
                        <i class="fas fa-file-invoice text-info" style="width: 16px;"></i> Invoice (Thermal)
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('sale.invoice.a4', $sale->id) }}" target="_blank" title="Print A4 Invoice">
                        <i class="fas fa-print" style="color: #c23321; width: 16px;"></i> A4 Size Print
                    </a>
                </li>

                <!-- 2. Booking / Dispatch Operations -->
                @if($isBooking && !$isConfirmed)
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 text-success fw-bold" href="{{ route('sales.edit', $sale->id) }}" title="Confirm Booking in Sale Screen">
                        <i class="fas fa-check-circle text-success" style="width: 16px;"></i> Confirm Booking
                    </a>
                </li>
                @endif

                @if($rem > 0)
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 text-primary fw-semibold" href="{{ route('sale.create.gatepass', $sale->id) }}" title="Create Outward Gate Pass">
                        <i class="fas fa-truck-loading text-primary" style="width: 16px;"></i> Create Gate Pass
                    </a>
                </li>
                @endif

                <li>
                    @php
                        // Check if DC already exists for this sale
                        $dcExists = \App\Models\WarehouseOrder::where('sale_id', $sale->id)->exists();
                        $draftBooking = $sale;
                        $isDraftPosted = $draftBooking && $draftBooking->status === 'draft_posted';
                        $needsWarehouseSelection = $isDraftPosted && !$dcExists;
                    @endphp

                    @if($needsWarehouseSelection)
                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('sale.warehouse.select', $sale->id) }}" title="Select warehouse for delivery">
                            <i class="fas fa-warehouse text-warning" style="width: 16px;"></i> Select Warehouse
                        </a>
                    @else
                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('sale.dc', $sale->id) }}" title="Delivery Challan">
                            <i class="fas fa-truck text-secondary" style="width: 16px;"></i> Delivery Challan (DC)
                        </a>
                    @endif
                </li>

                @if($rem > 0 && $isBooking)
                <li>
                    <form action="{{ route('sale.booking.confirm', $sale->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to confirm this booking and mark all {{ number_format($rem) }} items as delivered?');">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-success fw-semibold">
                            <i class="fas fa-check-double text-success" style="width: 16px;"></i> Mark as Delivered
                        </button>
                    </form>
                </li>
                @endif

                <li><hr class="dropdown-divider my-1"></li>

                <!-- 3. Edit & Returns -->
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('sales.edit', $sale->id) }}" title="Edit Sale">
                        <i class="fas fa-edit text-warning" style="width: 16px;"></i> Edit Sale
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('sales.return.create', $sale->id) }}" title="Return Sale">
                        <i class="fas fa-undo text-secondary" style="width: 16px;"></i> Return Sale
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 view-movement-btn" href="javascript:void(0)" data-sale-id="{{ $sale->id }}" title="Movement Details">
                        <i class="fas fa-history text-info" style="width: 16px;"></i> Movement Details
                    </a>
                </li>

                <!-- 4. Delete Option -->
                @can('sale.delete')
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete Invoice #{{ $sale->invoice_no }}? Stock, customer ledger, and account balances will be reverted.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger fw-semibold">
                            <i class="fas fa-trash-alt text-danger" style="width: 16px;"></i> Delete Sale
                        </button>
                    </form>
                </li>
                @endcan
            </ul>
        </div>
    </td>
</tr>
@endforeach

                </tbody>
            </table>
            </div>
            @if ($sales->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Showing {{ $sales->firstItem() }} to {{ $sales->lastItem() }} of {{ $sales->total() }} entries
                    </div>
                    <div>
                        {{ $sales->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- MOVEMENT & DELIVERY DETAILS MODAL -->
<div class="modal fade" id="movementModal" tabindex="-1" aria-labelledby="movementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0" style="border-radius: 12px;">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fs-6 fw-bold" id="movementModalLabel">
                    <i class="fas fa-truck-loading me-2 text-info"></i>Sale Movement & Delivery History
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="movementModalBody">
                <div class="text-center py-5" id="movementModalLoader">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted mb-0" style="font-size: 0.85rem;">Fetching item breakdown & movement details...</p>
                </div>

                <div id="movementModalContent" style="display: none;">
                    <!-- Sale Summary Header Card -->
                    <div class="card bg-light border-0 mb-3 shadow-sm" style="border-radius: 10px;">
                        <div class="card-body p-3">
                            <div class="row g-2 text-dark" style="font-size: 0.85rem;">
                                <div class="col-md-3"><strong>Invoice #:</strong> <span id="mdInvoiceNo" class="text-primary font-monospace fw-bold"></span></div>
                                <div class="col-md-3"><strong>Date:</strong> <span id="mdSaleDate"></span></div>
                                <div class="col-md-3"><strong>Customer:</strong> <span id="mdCustomerName" class="fw-bold"></span></div>
                                <div class="col-md-3"><strong>Party Type:</strong> <span id="mdPartyType"></span></div>
                                <div class="col-md-4 mt-2"><strong>Total Ordered Qty:</strong> <span id="mdTotalOrdered" class="badge bg-secondary ms-1"></span></div>
                                <div class="col-md-4 mt-2"><strong>Total Delivered Qty:</strong> <span id="mdTotalDelivered" class="badge bg-success ms-1"></span></div>
                                <div class="col-md-4 mt-2"><strong>Total Remaining Qty:</strong> <span id="mdTotalRemaining" class="badge bg-dark ms-1"></span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Line Items Remaining Breakdown Table -->
                    <h6 class="fw-bold mb-2 text-dark d-flex align-items-center" style="font-size: 0.9rem;">
                        <i class="fas fa-boxes me-2 text-primary"></i>Ordered vs Delivered Items Breakdown
                    </h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 0.82rem;">
                            <thead class="table-secondary">
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Code</th>
                                    <th>Unit</th>
                                    <th class="text-center">Ordered Qty</th>
                                    <th class="text-center">Delivered Qty</th>
                                    <th class="text-center">Remaining Qty</th>
                                </tr>
                            </thead>
                            <tbody id="mdItemsTableBody">
                                <!-- Loaded dynamically -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Movement History Log Timeline -->
                    <h6 class="fw-bold mb-2 text-dark d-flex align-items-center" style="font-size: 0.9rem;">
                        <i class="fas fa-stream me-2 text-info"></i>Movement & Dispatch Logs (When & How Delivered)
                    </h6>
                    <div id="mdMovementsList">
                        <!-- Loaded dynamically -->
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var searchInput = document.getElementById('invoiceSearch');
        if(searchInput) {
            var searchTimer = null;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimer);
                var form = this.closest('form');
                if (form) {
                    searchTimer = setTimeout(function() {
                        form.submit();
                    }, 500);
                }
            });

            searchInput.addEventListener('keyup', function() {
                var filterTrim = this.value.toUpperCase().trim();
                var isNum = /^\d+$/.test(filterTrim);
                var numVal = isNum ? parseInt(filterTrim, 10).toString() : null;

                var rows = document.querySelectorAll('#salesTable tbody tr');
                
                rows.forEach(function(row) {
                    var match = false;
                    
                    if (filterTrim === "") {
                        match = true;
                    } else if (isNum) {
                        var cells = row.querySelectorAll('td');
                        cells.forEach(function(cell) {
                            var cellText = (cell.textContent || cell.innerText).trim().toUpperCase();
                            
                            // 1. Smart Invoice Match
                            if (cellText.startsWith('INV-')) {
                                var nums = cellText.match(/\d+/g);
                                if (nums && parseInt(nums[0], 10).toString() === numVal) {
                                    match = true;
                                }
                            }
                            // 2. Exact ID match
                            else if (cellText === numVal) {
                                match = true;
                            }
                            // 3. General loose match (only for numbers longer than 2 digits)
                            else if (filterTrim.length > 2 && cellText.indexOf(filterTrim) > -1) {
                                var isDate = /^\d{2}-\d{2}-\d{4}$/.test(cellText);
                                if (!isDate) {
                                    match = true;
                                }
                            }
                        });
                    } else {
                        // Standard text match
                        var upperText = (row.textContent || row.innerText).toUpperCase();
                        if (upperText.indexOf(filterTrim) > -1) {
                            match = true;
                        }
                    }

                    row.style.display = match ? "" : "none";
                });
            });
        }
        
        // Fix for dropdown clipping in responsive tables
        function openDropdown($el) {
            var $dropdown = $el.data('dropdown-menu');
            if (!$dropdown || $dropdown.length === 0) {
                $dropdown = $el.closest('.btn-group').find('.dropdown-menu');
                $el.data('dropdown-menu', $dropdown);
            }
            if (!$dropdown || $dropdown.length === 0) return;

            // Hide others
            $('.dropdown-appended').not($dropdown).hide();

            // Append to body
            if (!$dropdown.hasClass('dropdown-appended')) {
                $('body').append($dropdown);
                $dropdown.addClass('dropdown-appended');
            }
            
            $dropdown.show();
            var offset = $el.offset();
            var leftPos = offset.left - ($dropdown.outerWidth() - $el.outerWidth());
            if (leftPos < 0) leftPos = 10;

            $dropdown.css({
                'position': 'absolute',
                'top': offset.top + $el.outerHeight(),
                'left': leftPos,
                'z-index': 10500
            });
        }

        // Open on Hover
        $(document).on('mouseenter', '.dropdown-toggle', function() {
            clearTimeout(closeTimer);
            openDropdown($(this));
        });

        // Open on Click (Toggle)
        $(document).on('click', '.dropdown-toggle', function (e) {
            e.stopPropagation();
            var $dropdown = $(this).data('dropdown-menu') || $(this).closest('.btn-group').find('.dropdown-menu');
            if ($dropdown && $dropdown.hasClass('dropdown-appended') && $dropdown.is(':visible')) {
                $dropdown.hide();
            } else {
                openDropdown($(this));
            }
        });

        // Close when clicking outside
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.dropdown-toggle').length && !$(e.target).closest('.dropdown-menu').length) {
                $('.dropdown-appended').hide();
            }
        });

        var closeTimer;

        // Small delay to move from button to menu
        $(document).on('mouseleave', '.dropdown-toggle', function() {
            var $el = $(this);
            var $dropdown = $el.data('dropdown-menu');
            if ($dropdown && $dropdown.is(':visible')) {
                closeTimer = setTimeout(function() {
                    $dropdown.hide();
                }, 150); 
            }
        });

        // Keep open if moving into menu
        $(document).on('mouseenter', '.dropdown-appended', function() {
            clearTimeout(closeTimer);
        });

        // Close when leaving menu
        $(document).on('mouseleave', '.dropdown-appended', function() {
            $(this).hide();
        });

        // ✅ Movement Details Modal AJAX Trigger
        $(document).on('click', '.view-movement-btn', function(e) {
            e.preventDefault();
            $('.dropdown-appended').hide(); // Hide any active open dropdown

            var saleId = $(this).data('sale-id');
            if (!saleId) return;
            
            $('#movementModal').modal('show');
            $('#movementModalLoader').show();
            $('#movementModalContent').hide();

            $.ajax({
                url: '/sale/' + saleId + '/movement-details',
                method: 'GET',
                success: function(res) {
                    if (res.success) {
                        $('#mdInvoiceNo').text(res.sale.invoice_no);
                        $('#mdSaleDate').text(res.sale.date);
                        $('#mdCustomerName').text(res.sale.customer_name);
                        $('#mdPartyType').text(res.sale.party_type);
                        $('#mdTotalOrdered').text(res.sale.total_ordered);
                        $('#mdTotalDelivered').text(res.sale.total_delivered);
                        $('#mdTotalRemaining').text(res.sale.total_remaining);

                        // Populate Items Table
                        var itemsHtml = '';
                        $.each(res.items, function(idx, item) {
                            var remClass = item.remaining_qty > 0 ? 'fw-bold text-dark' : 'text-success';
                            itemsHtml += '<tr>' +
                                '<td>' + (idx + 1) + '</td>' +
                                '<td><strong>' + item.product_name + '</strong></td>' +
                                '<td>' + (item.item_code || '-') + '</td>' +
                                '<td>' + (item.unit || '-') + '</td>' +
                                '<td class="text-center">' + item.ordered_qty + '</td>' +
                                '<td class="text-center text-success fw-bold">' + item.delivered_qty + '</td>' +
                                '<td class="text-center ' + remClass + '">' + item.remaining_qty + '</td>' +
                            '</tr>';
                        });
                        $('#mdItemsTableBody').html(itemsHtml);

                        // Populate Movements Timeline
                        var movHtml = '';
                        if (res.movements && res.movements.length > 0) {
                            $.each(res.movements, function(idx, mov) {
                                var statusBadge = mov.status === 'Delivered' ? 'bg-success' : 'bg-dark text-white';
                                
                                var itemsList = '';
                                $.each(mov.items, function(iIdx, mi) {
                                    itemsList += '<span class="badge bg-light text-dark border me-1 mb-1" style="font-weight: 500; font-size: 0.78rem;">' + 
                                        mi.product_name + ': <strong>' + mi.qty + ' ' + (mi.unit || '') + '</strong></span> ';
                                });

                                movHtml += '<div class="card border mb-2 shadow-sm" style="border-radius: 8px;">' +
                                    '<div class="card-header bg-white py-2 d-flex justify-content-between align-items-center" style="font-size: 0.82rem;">' +
                                        '<div><strong class="text-dark"><i class="fas fa-truck text-primary me-1"></i>' + mov.type + ' (' + mov.doc_no + ')</strong>' +
                                        (mov.dc_no && mov.dc_no !== 'N/A' ? ' <span class="text-muted ms-2">[DC #: ' + mov.dc_no + ']</span>' : '') + '</div>' +
                                        '<div><span class="badge ' + statusBadge + ' me-2">' + mov.status + '</span><small class="text-muted"><i class="far fa-calendar-alt me-1"></i>' + mov.date + '</small></div>' +
                                    '</div>' +
                                    '<div class="card-body p-3" style="font-size: 0.8rem;">' +
                                        '<div class="row g-2 mb-2 text-muted">' +
                                            '<div class="col-md-4"><i class="fas fa-map-marker-alt text-danger me-1"></i>Location: <strong class="text-dark">' + mov.location + '</strong></div>' +
                                            '<div class="col-md-4"><i class="fas fa-shipping-fast text-info me-1"></i>Transporter: <strong class="text-dark">' + mov.transporter + '</strong></div>' +
                                            '<div class="col-md-4"><i class="fas fa-user-check text-secondary me-1"></i>Driver/Vehicle: <strong class="text-dark">' + mov.driver + ' (' + mov.vehicle + ')</strong></div>' +
                                        '</div>' +
                                        '<div><strong>Dispatched Items:</strong><div class="mt-1">' + itemsList + '</div></div>' +
                                        (mov.remarks ? '<div class="mt-2 text-muted"><small><em>Remarks: ' + mov.remarks + '</em></small></div>' : '') +
                                    '</div>' +
                                '</div>';
                            });
                        } else {
                            movHtml = '<div class="alert alert-secondary py-3 text-center mb-0" style="font-size: 0.85rem;">No movement or gatepass records found for this sale.</div>';
                        }
                        $('#mdMovementsList').html(movHtml);

                        $('#movementModalLoader').hide();
                        $('#movementModalContent').show();
                    } else {
                        alert(res.message || 'Could not load movement details.');
                        $('#movementModal').modal('hide');
                    }
                },
                error: function() {
                    alert('Error fetching movement details.');
                    $('#movementModal').modal('hide');
                }
            });
        });

        // ✅ Print Sales Records (Clean A4 Landscape Preview + Export)
        var btnPrintSales = document.getElementById('btnPrintSalesList');
        if (btnPrintSales) {
            btnPrintSales.addEventListener('click', function() {
                var isSuperAdmin = {{ (Auth::check() && Auth::user()->hasRole('super admin')) ? 'true' : 'false' }};
                var showRecvAcc = {{ $showRecvAcc ? 'true' : 'false' }};
                var showDelivQty = {{ $showDelivQty ? 'true' : 'false' }};
                var companyName = @json($settings->invoice_company_name ?? 'AMEEN & SONS');
                var activeFilter = @json($filter ?? 'today');
                var fromDate = @json($fromDate ?? '');
                var toDate = @json($toDate ?? '');
                var searchVal = (document.getElementById('invoiceSearch') ? document.getElementById('invoiceSearch').value.trim() : '');

                var periodParts = [];
                if (activeFilter === 'range') {
                    periodParts.push('Date Range: ' + (fromDate || 'Start') + ' to ' + (toDate || 'Today'));
                } else if (activeFilter === 'all') {
                    periodParts.push('Filter: All Sales');
                } else {
                    periodParts.push('Filter: Today (' + new Date().toLocaleDateString('en-GB') + ')');
                }
                if (searchVal) {
                    periodParts.push('Search: "' + searchVal + '"');
                }
                periodParts.push('Printed: ' + new Date().toLocaleString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }));
                var periodStr = periodParts.join('  |  ');

                function escHtml(str) {
                    return String(str == null ? '' : str)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');
                }
                function fmtNum(val) {
                    return Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

                var visibleRows = Array.from(document.querySelectorAll('#salesTable tbody tr.sale-data-row'))
                    .filter(function(tr) { return tr.style.display !== 'none'; });

                if (visibleRows.length === 0) {
                    alert('No sales records to print for the current filter/search.');
                    return;
                }

                var sumTotal = 0, sumDiscount = 0, sumPaid = 0, sumBalance = 0;
                var exportData = [];
                var bodyHtml = '';

                visibleRows.forEach(function(tr, idx) {
                    var d = tr.dataset;
                    var total = parseFloat(d.total) || 0;
                    var discount = parseFloat(d.discount) || 0;
                    var paid = parseFloat(d.paid) || 0;
                    var balance = parseFloat(d.balance) || 0;

                    sumTotal += total;
                    sumDiscount += discount;
                    sumPaid += paid;
                    sumBalance += balance;

                    exportData.push({
                        sr: idx + 1,
                        id: d.id || '',
                        branch: d.branch || '',
                        invoice: d.invoice || '',
                        bookingRef: d.bookingRef || '',
                        type: (d.type || '') + (d.party ? ' (' + d.party + ')' : ''),
                        customer: d.customerUr || d.customer || '',
                        total: total.toFixed(2),
                        discount: discount.toFixed(2),
                        paid: paid.toFixed(2),
                        account: d.account || '',
                        balance: balance.toFixed(2),
                        delivery: d.delivery || '',
                        date: d.date || ''
                    });

                    var custNameDisplay = d.customerUr ? d.customerUr : d.customer;
                    var custCellStyle = d.customerUr ? ' style="direction:rtl; text-align:right; font-family:\'Noto Nastaliq Urdu\', \'Jameel Noori Nastaleeq\', \'Segoe UI\', Tahoma, Arial, sans-serif;"' : '';

                    bodyHtml += '<tr>' +
                        '<td class="tc">' + (idx + 1) + '</td>' +
                        '<td class="tc">' + escHtml(d.id) + '</td>' +
                        '<td class="fw-b" style="white-space:nowrap;">' + escHtml(d.invoice) + (d.bookingRef ? '<div class="sub-txt">' + escHtml(d.bookingRef) + '</div>' : '') + '</td>' +
                        '<td class="tc">' + escHtml(d.type) + '<div class="sub-txt">' + escHtml(d.party) + '</div></td>' +
                        '<td' + custCellStyle + '>' + escHtml(custNameDisplay) + '</td>' +
                        '<td class="tr fw-b">' + fmtNum(total) + '</td>' +
                        '<td class="tr">' + (discount > 0 ? fmtNum(discount) : '—') + '</td>' +
                        '<td class="tr">' + (paid > 0 ? fmtNum(paid) : '—') + '</td>' +
                        (showRecvAcc ? '<td>' + (d.account ? escHtml(d.account) : '—') + '</td>' : '') +
                        '<td class="tr fw-b ' + (balance > 0 ? 'txt-red' : 'txt-green') + '">' + (balance > 0 ? fmtNum(balance) : 'Paid') + '</td>' +
                        (showDelivQty ? '<td class="tc">' + escHtml(d.delivery) + '</td>' : '') +
                        '<td class="tc" style="white-space:nowrap;">' + escHtml(d.date) + '</td>' +
                    '</tr>';
                });

                var headerCols = '<th class="tc" style="width:36px;">#</th>' +
                    '<th class="tc" style="width:48px;">ID</th>' +
                    '<th>Invoice No</th>' +
                    '<th class="tc">Type</th>' +
                    '<th>Customer Name</th>' +
                    '<th class="tr">Total Amount</th>' +
                    '<th class="tr">Discount</th>' +
                    '<th class="tr">Advance / Paid</th>' +
                    (showRecvAcc ? '<th>Received In</th>' : '') +
                    '<th class="tr">Balance Due</th>' +
                    (showDelivQty ? '<th class="tc">Delivery Status</th>' : '') +
                    '<th class="tc" style="width:94px;">Date</th>';

                var fixedLeftCols = 5;
                var footerHtml = '<tr>' +
                    '<td colspan="' + fixedLeftCols + '" class="tr fw-b">GRAND TOTAL (' + visibleRows.length + ' Records)</td>' +
                    '<td class="tr fw-b">' + fmtNum(sumTotal) + '</td>' +
                    '<td class="tr fw-b">' + fmtNum(sumDiscount) + '</td>' +
                    '<td class="tr fw-b">' + fmtNum(sumPaid) + '</td>' +
                    (showRecvAcc ? '<td></td>' : '') +
                    '<td class="tr fw-b txt-red">' + fmtNum(sumBalance) + '</td>' +
                    (showDelivQty ? '<td></td>' : '') +
                    '<td></td>' +
                '</tr>';

                var win = window.open('', '_blank');
                if (!win) {
                    window.print();
                    return;
                }

                win.document.write('<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Sales Records Print</title>' +
                    '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">' +
                    '<style>' +
                    '* { box-sizing: border-box; }' +
                    'body { margin: 0; padding: 20px 16px 40px 16px; background: #f1f5f9; color: #000; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }' +
                    '.action-toolbar { max-width: 1300px; margin: 0 auto 12px auto; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }' +
                    '.report-badge { font-size: 13.5px; font-weight: 700; color: #1e3a5f; display: flex; align-items: center; gap: 8px; }' +
                    '.btn-action { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; font-size: 12.5px; font-weight: 700; border-radius: 6px; cursor: pointer; border: 1px solid #cbd5e1; background: #fff; color: #1e293b; }' +
                    '.btn-action:hover { background: #f8fafc; }' +
                    '.btn-excel { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }' +
                    '.btn-primary-p { background: #1e3a5f; color: #fff; border-color: #1e3a5f; }' +
                    '.page-card { width: 100%; max-width: 960px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }' +
                    '.rpt-header { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; }' +
                    '.rpt-company { font-size: 16px; font-weight: 800; letter-spacing: 0.04em; text-transform: uppercase; color: #000; }' +
                    '.rpt-title { font-size: 22px; font-weight: 800; color: #000; margin: 2px 0; }' +
                    '.rpt-meta { font-size: 13px; color: #000; font-weight: 600; text-align: right; }' +
                    '.kpi-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin-bottom: 12px; }' +
                    '.kpi-box { border: 1.5px solid #000; border-radius: 4px; padding: 6px 8px; background: #fff; }' +
                    '.kpi-label { font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: #000; }' +
                    '.kpi-val { font-size: 16.5px; font-weight: 800; color: #000; margin-top: 2px; font-variant-numeric: tabular-nums; }' +
                    'table { width: 100%; border-collapse: collapse; border: 1.8px solid #000; font-size: 14px; color: #000; }' +
                    'thead { display: table-header-group; }' +
                    'tfoot { display: table-row-group; }' +
                    'tr { page-break-inside: avoid; }' +
                    'th { background: #f1f5f9; color: #000; font-weight: 800; font-size: 12.5px; text-transform: uppercase; border: 1.3px solid #000; padding: 6px 5px; text-align: left; }' +
                    'td { border: 1.1px solid #000; padding: 5.5px 5px; vertical-align: middle; color: #000; font-weight: 500; font-variant-numeric: tabular-nums; }' +
                    'tbody tr:nth-child(even) { background: #f8fafc; }' +
                    'tfoot td { background: #e2e8f0; border: 1.8px solid #000; font-size: 14.5px; font-weight: 700; color: #000; padding: 6px 5px; }' +
                    '.tc { text-align: center !important; } .tr { text-align: right !important; } .fw-b { font-weight: 700; }' +
                    '.sub-txt { font-size: 12px; color: #000; font-weight: 500; }' +
                    '.txt-red { color: #000 !important; } .txt-green { color: #000 !important; }' +
                    '@media print {' +
                    '  @page { size: A4 portrait; margin: 7mm 8mm; }' +
                    '  html, body { width: 100% !important; max-width: 100% !important; background: #fff !important; padding: 0 !important; margin: 0 !important; }' +
                    '  .no-print { display: none !important; }' +
                    '  .page-card { width: 100% !important; border: none !important; box-shadow: none !important; padding: 0 !important; margin: 0 !important; max-width: 100% !important; }' +
                    '  .rpt-title { font-size: 19px !important; }' +
                    '  .rpt-meta { font-size: 11px !important; }' +
                    '  .kpi-label { font-size: 9.5px !important; }' +
                    '  .kpi-val { font-size: 14px !important; }' +
                    '  table { width: 100% !important; max-width: 100% !important; font-size: 12px !important; }' +
                    '  th { font-size: 10.5px !important; padding: 5px 3.5px !important; }' +
                    '  td { font-size: 12px !important; padding: 4.5px 3.5px !important; word-break: break-word; }' +
                    '  tfoot td { font-size: 12.5px !important; padding: 5px 3.5px !important; }' +
                    '  .sub-txt { font-size: 10.5px !important; }' +
                    '}' +
                    '</style></head><body>' +
                    '<div class="action-toolbar no-print">' +
                        '<div class="report-badge"><i class="fas fa-receipt"></i> <span>Sales Records (' + visibleRows.length + ' Invoices)</span></div>' +
                        '<div style="display:flex; gap:8px;">' +
                            '<button id="btnExportSalesExcel" class="btn-action btn-excel"><i class="fas fa-file-excel"></i> Export Excel</button>' +
                            '<button class="btn-action btn-primary-p" onclick="window.print()"><i class="fas fa-print"></i> Print</button>' +
                            '<button class="btn-action" onclick="window.close()"><i class="fas fa-times"></i> Close</button>' +
                        '</div>' +
                    '</div>' +
                    '<div class="page-card">' +
                        '<div class="rpt-header">' +
                            '<div>' +
                                '<div class="rpt-title">SALES RECORDS REPORT</div>' +
                            '</div>' +
                            '<div class="rpt-meta">' + escHtml(periodStr) + '</div>' +
                        '</div>' +
                        '<div class="kpi-grid">' +
                            '<div class="kpi-box"><div class="kpi-label">Total Invoices</div><div class="kpi-val">' + visibleRows.length + '</div></div>' +
                            '<div class="kpi-box"><div class="kpi-label">Total Amount</div><div class="kpi-val">' + fmtNum(sumTotal) + '</div></div>' +
                            '<div class="kpi-box"><div class="kpi-label">Total Discount</div><div class="kpi-val">' + fmtNum(sumDiscount) + '</div></div>' +
                            '<div class="kpi-box"><div class="kpi-label">Advance / Paid</div><div class="kpi-val txt-green">' + fmtNum(sumPaid) + '</div></div>' +
                            '<div class="kpi-box"><div class="kpi-label">Balance Due</div><div class="kpi-val txt-red">' + fmtNum(sumBalance) + '</div></div>' +
                        '</div>' +
                        '<table><thead><tr>' + headerCols + '</tr></thead><tbody>' + bodyHtml + '</tbody></table>' +
                    '</div></body></html>');
                win.document.close();

                var sc = win.document.createElement('script');
                sc.textContent = 'var exportRows = ' + JSON.stringify(exportData) + ';' +
                    'document.getElementById("btnExportSalesExcel").addEventListener("click", function() {' +
                    '  var headers = ["#", "ID", "Branch", "Invoice No", "Booking Ref", "Type", "Customer", "Total Amount", "Discount", "Advance/Paid", "Received In", "Balance Due", "Delivery Status", "Date"];' +
                    '  var lines = [headers.join(",")];' +
                    '  exportRows.forEach(function(r) {' +
                    '    var row = [r.sr, r.id, r.branch, r.invoice, r.bookingRef, r.type, r.customer, r.total, r.discount, r.paid, r.account, r.balance, r.delivery, r.date].map(function(v) {' +
                    '      return "\\"" + String(v || "").replace(/"/g, "\\"\\"") + "\\"";' +
                    '    });' +
                    '    lines.push(row.join(","));' +
                    '  });' +
                    '  var blob = new Blob(["\\uFEFF" + lines.join("\\r\\n")], { type: "text/csv;charset=utf-8;" });' +
                    '  var url = URL.createObjectURL(blob);' +
                    '  var a = document.createElement("a");' +
                    '  a.href = url; a.download = "Sales_Records_" + new Date().toISOString().slice(0,10) + ".csv";' +
                    '  document.body.appendChild(a); a.click(); document.body.removeChild(a);' +
                    '});';
                win.document.body.appendChild(sc);
                win.focus();
            });
        }
        
        $(document).on('change', '.sale-print-checkbox', function() {
            var $cb = $(this);
            var saleId = $cb.data('id');
            var isPrinted = $cb.is(':checked') ? 1 : 0;
            $.ajax({
                url: '/sale/' + saleId + '/toggle-print',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    is_printed: isPrinted
                },
                error: function() {
                    $cb.prop('checked', !isPrinted);
                    alert('Could not update print status.');
                }
            });
        });

    });
</script>
@endsection

@endsection
