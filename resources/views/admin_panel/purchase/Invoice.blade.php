@extends('admin_panel.layout.app')

@section('content')
<style>
    body {
        font-family: 'Inter', Arial, Helvetica, sans-serif;
        background: #f4f6f9;
        color: #000;
    }

    .inv-wrapper {
        background-color: #f4f6f9;
        min-height: 100vh;
        padding: 1rem 0 2.5rem 0;
        color: #000;
    }

    /* Top Action Bar */
    .inv-toolbar {
        max-width: 980px;
        margin: 0 auto 0.85rem auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    /* Main White Document Card (Sale Invoice Style) */
    .invoice-wrapper {
        background: #fff;
        padding: 18px 24px;
        max-width: 980px;
        margin: 0 auto;
        border-radius: 6px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        color: #000;
    }

    .invoice-badge-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: 1px;
        color: #000;
        line-height: 1.1;
        text-transform: uppercase;
        margin: 0;
    }

    .invoice-badge-box {
        border: 2px solid #000;
        border-radius: 6px;
        padding: 5px 14px;
        text-align: center;
        background: #fff;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .invoice-badge-inv {
        font-size: 15px;
        font-weight: 800;
        color: #000;
    }

    .invoice-badge-date {
        font-size: 14px;
        font-weight: 700;
        color: #000;
    }

    .inv-branch-line {
        font-size: 12.5px;
        font-weight: 700;
        color: #000;
        margin-top: 4px;
    }

    .inv-sub-meta {
        font-size: 12.5px;
        font-weight: 700;
        color: #000;
        margin-top: 4px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .header-divider {
        border-top: 2px dashed #000;
        margin: 10px 0 12px 0;
    }

    /* Info Boxes Grid (Sale Invoice Black-Bordered Style) */
    .inv-info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 10px;
    }

    .inv-info-box {
        border: 2px solid #000;
        border-radius: 5px;
        padding: 8px 12px;
        background: #fafafa;
        color: #000;
    }

    .inv-info-label {
        font-size: 11px;
        font-weight: 800;
        color: #000;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1.5px solid #000;
        padding-bottom: 3px;
        margin-bottom: 5px;
    }

    .inv-info-value {
        font-size: 15px;
        font-weight: 800;
        color: #000;
        line-height: 1.3;
    }

    .inv-info-sub {
        font-size: 12.5px;
        font-weight: 600;
        color: #1e293b;
        margin-top: 2px;
    }

    /* Main Items Table (Sale Invoice Style) */
    .invoice-table {
        width: 100%;
        border-collapse: collapse;
        border: 2px solid #000;
        margin-top: 8px;
    }

    .invoice-table thead th {
        border: 2px solid #000;
        padding: 7px 8px;
        background: #f8fafc;
        color: #000;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        vertical-align: middle;
        line-height: 1.2;
    }

    .invoice-table tbody td {
        border: 2px solid #000;
        padding: 6px 8px;
        font-size: 14px;
        color: #000;
        vertical-align: middle;
        line-height: 1.3;
    }

    .invoice-table tfoot td {
        border: 2px solid #000;
        padding: 7px 8px;
        background: #f8fafc;
        color: #000;
        font-weight: 800;
        font-size: 14px;
        vertical-align: middle;
    }

    .item-title {
        font-weight: 800;
        color: #000;
        font-size: 14px;
    }

    .item-brand {
        font-size: 11.5px;
        color: #334155;
        text-transform: uppercase;
        font-weight: 700;
    }

    .inv-chip {
        display: inline-block;
        border: 1.5px solid #000;
        background: #fff;
        color: #000;
        border-radius: 4px;
        padding: 1px 6px;
        font-size: 10px;
        font-weight: 800;
    }

    /* Summary & Payment Details Section */
    .inv-summary-flex {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-top: 12px;
        page-break-inside: avoid;
    }

    .inv-summary-left {
        width: 45%;
    }

    .inv-summary-right {
        width: 52%;
    }

    .summary-table {
        width: 100%;
        border-collapse: collapse;
        border: 2px solid #000;
        font-size: 14.5px;
        font-weight: 700;
        color: #000;
    }

    .summary-table td {
        padding: 6px 10px;
        border: 2px solid #000;
        line-height: 1.3;
        font-size: 14.5px;
    }

    .payment-remarks-title {
        font-size: 15.5px;
        font-weight: 800;
        color: #000;
        margin-bottom: 0;
    }

    .paid-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .payment-remarks-line {
        border-top: 2px solid #000;
        margin: 4px 0 8px 0;
        width: 100%;
    }

    .payment-history-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 8px;
        font-size: 12.5px;
    }

    .payment-history-table th {
        border-bottom: 1.5px solid #000;
        padding: 4px 6px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #000;
    }

    .payment-history-table td {
        border-bottom: 1px dashed #94a3b8;
        padding: 5px 6px;
        font-weight: 700;
        color: #000;
    }

    .payment-history-table tfoot td {
        border-top: 1.5px solid #000;
        border-bottom: none;
        padding: 5px 6px;
        font-weight: 800;
        color: #000;
    }

    .inv-note-inline {
        border: 1.5px dashed #000;
        border-radius: 5px;
        padding: 6px 10px;
        background: #fafafa;
        font-size: 12.5px;
        color: #000;
        margin-bottom: 8px;
    }

    .amount-in-words {
        font-size: 14.5px;
        font-weight: 800;
        color: #000;
        line-height: 1.4;
        background: #f8fafc;
        padding: 6px 12px;
        border-radius: 5px;
        border: 2px solid #000;
    }

    /* Signature Section */
    .inv-sig-section {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        padding: 2.25rem 0.5rem 0.25rem;
        text-align: center;
    }

    .inv-sig-line {
        border-top: 1.5px solid #000;
        padding-top: 5px;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        color: #000;
        letter-spacing: 0.04em;
    }

    @media (max-width: 768px) {
        .inv-info-grid {
            grid-template-columns: 1fr;
        }
        .inv-summary-flex {
            flex-direction: column;
        }
        .inv-summary-left,
        .inv-summary-right {
            width: 100%;
        }
    }

    /* Print Styles (Matching Sale Invoice) */
    @media print {
        nav.rt_nav_header,
        .rt_nav_header,
        .top_nav,
        .nav-bottom,
        footer,
        .footer-area,
        .no-print,
        .navbar,
        .header,
        .sidebar,
        .navbar-toggler,
        .modal,
        .modal-backdrop {
            display: none !important;
            height: 0 !important;
            visibility: hidden !important;
        }

        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            color: #000000 !important;
        }

        .container-scroller,
        .main-content,
        .main-content-inner,
        .content-wrapper,
        .container-fluid,
        .inv-wrapper {
            padding: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
            min-height: auto !important;
        }

        .invoice-wrapper {
            box-shadow: none !important;
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 auto !important;
            padding: 10px 14px !important;
            border: none !important;
            color: #000000 !important;
        }

        @page {
            size: A4 portrait;
            margin: 8mm 8mm;
        }

        .invoice-badge-box {
            border: 2.5px solid #000000 !important;
            background: #ffffff !important;
        }

        .invoice-badge-title {
            font-size: 24px !important;
            font-weight: 900 !important;
            color: #000000 !important;
        }

        .header-divider {
            border-top: 2.5px dashed #000000 !important;
        }

        .inv-info-box {
            border: 2px solid #000000 !important;
            background: #ffffff !important;
            color: #000000 !important;
        }

        .invoice-table {
            border: 2.5px solid #000000 !important;
        }

        .invoice-table thead th {
            background-color: #ededed !important;
            color: #000000 !important;
            border: 2px solid #000000 !important;
            font-weight: 900 !important;
        }

        .invoice-table tbody td,
        .invoice-table tfoot td {
            color: #000000 !important;
            border: 2px solid #000000 !important;
        }

        .summary-table {
            border: 2.5px solid #000000 !important;
        }

        .summary-table td {
            border: 2px solid #000000 !important;
            color: #000000 !important;
        }

        .payment-remarks-line {
            border-top: 2.5px solid #000000 !important;
        }

        .paid-badge {
            border: 1.5px solid #000000 !important;
            color: #000000 !important;
            background: #ffffff !important;
        }

        .amount-in-words {
            color: #000000 !important;
            border: 2px solid #000000 !important;
            background: #ffffff !important;
        }

        tr {
            page-break-inside: avoid;
        }
    }
</style>

<div class="inv-wrapper">
    <div class="container-fluid px-3">

        {{-- Top Toolbar --}}
        <div class="inv-toolbar no-print">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('Purchase.home') }}" class="btn btn-sm btn-outline-dark font-weight-bold" style="border-radius: 6px; background: #fff;">
                    <i class="fas fa-arrow-left me-1"></i> Back to Purchases
                </a>
                <span class="text-muted">|</span>
                <span class="font-weight-bold text-dark" style="font-size: 14px;">Purchase Invoice #{{ $purchase->invoice_no }}</span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @can('purchase.edit')
                    <a href="{{ route('purchase.edit', $purchase->id) }}" class="btn btn-sm btn-outline-primary font-weight-bold shadow-sm" style="border-radius: 6px; background: #fff;">
                        <i class="fas fa-edit me-1"></i> Edit Purchase
                    </a>
                @endcan

                @if($purchase->due_amount > 0)
                    <button type="button" class="btn btn-sm btn-success font-weight-bold shadow-sm" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#payInvoiceModal">
                        <i class="fas fa-hand-holding-usd me-1"></i> Record Payment
                    </button>
                @endif

                <button onclick="shareWhatsApp()" class="btn btn-sm btn-outline-success font-weight-bold shadow-sm" style="border-color:#25D366; color:#25D366; background: #fff; border-radius: 6px;">
                    <i class="fab fa-whatsapp me-1"></i> WhatsApp
                </button>
                <button onclick="exportPDF()" class="btn btn-sm btn-outline-danger font-weight-bold shadow-sm" style="background: #fff; border-radius: 6px;">
                    <i class="fas fa-file-pdf me-1"></i> Download PDF
                </button>
                <button onclick="window.print()" class="btn btn-sm btn-dark px-3 font-weight-bold shadow-sm" style="border-radius: 6px;">
                    <i class="fas fa-print me-1"></i> Print Invoice
                </button>
            </div>
        </div>

        {{-- Main Invoice Document Card --}}
        <div id="pi-content" class="invoice-wrapper">

            {{-- HEADER SECTION (Sale Invoice Style) --}}
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h1 class="invoice-badge-title">PURCHASE INVOICE</h1>
                        @if($purchase->due_amount <= 0)
                            <span class="paid-badge" style="background: #166534; color: #fff;">
                                FULLY PAID &amp; SETTLED
                            </span>
                        @elseif($purchase->paid_amount > 0)
                            <span class="paid-badge" style="background: #d97706; color: #fff;">
                                PARTIAL PAID (DUE: Rs. {{ number_format($purchase->due_amount, 2) }})
                            </span>
                        @else
                            <span class="paid-badge" style="background: #b91c1c; color: #fff;">
                                UNPAID / ON CREDIT
                            </span>
                        @endif
                    </div>
                    <div class="inv-branch-line">
                        {{ $purchase->branch->name ?? 'Ameen & Sons Main' }} &mdash; {{ $purchase->branch->address ?? 'Corporate Procurement HQ' }}
                    </div>
                    @if(!empty($purchase->manual_invoice) || !empty($purchase->vendor_invoice_no))
                        <div class="inv-sub-meta">
                            @if(!empty($purchase->manual_invoice))
                                <span>M. BILL#: <strong>{{ $purchase->manual_invoice }}</strong></span>
                            @endif
                            @if(!empty($purchase->vendor_invoice_no))
                                <span>VENDOR INV#: <strong>{{ $purchase->vendor_invoice_no }}</strong></span>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="invoice-badge-box">
                    <span class="invoice-badge-inv">INV #: {{ $purchase->invoice_no }}</span>
                    <span style="border-right: 1.5px solid #000; height: 14px; display: inline-block;"></span>
                    <span class="invoice-badge-date">DATE: {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') }}</span>
                </div>
            </div>

            {{-- DASHED DIVIDER --}}
            <div class="header-divider"></div>

            {{-- 3-BOX INFORMATION GRID --}}
            <div class="inv-info-grid">
                {{-- Box 1: Invoice Details --}}
                <div class="inv-info-box">
                    <div class="inv-info-label">Invoice Details</div>
                    <div class="inv-info-value">{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M, Y') }}</div>
                    <div class="inv-info-sub">Type: <strong>{{ ucfirst($purchase->purchase_type ?? 'local') }} Purchase</strong></div>
                    @if(!empty($purchase->manual_invoice))
                        <div class="inv-info-sub">M. Bill#: <strong>{{ $purchase->manual_invoice }}</strong></div>
                    @endif
                    @if(!empty($purchase->vendor_invoice_no))
                        <div class="inv-info-sub">Vendor Inv#: <strong>{{ $purchase->vendor_invoice_no }}</strong></div>
                    @endif
                    @if($purchase->inwardGatepasses && $purchase->inwardGatepasses->count() > 0)
                        <div class="inv-info-sub mt-1 pt-1" style="border-top: 1px dashed #000;">
                            Gatepass Ref:
                            <strong>
                                {{ $purchase->inwardGatepasses->map(function($ig) {
                                    return 'GP-' . str_pad($ig->id, 4, '0', STR_PAD_LEFT);
                                })->implode(', ') }}
                            </strong>
                        </div>
                    @endif
                </div>

                {{-- Box 2: Supplier / Vendor / Customer --}}
                <div class="inv-info-box">
                    @if($purchase->party_type === 'customer' || $purchase->customer_id)
                        <div class="inv-info-label">Customer / Contra Party</div>
                        <div class="inv-info-value text-uppercase">
                            {{ $purchase->customer->customer_name ?? $purchase->vendor_name ?? 'Customer' }}
                        </div>
                        <div class="inv-info-sub">Phone: <strong>{{ $purchase->customer->mobile ?? 'N/A' }}</strong></div>
                    @else
                        <div class="inv-info-label">Supplier / Vendor</div>
                        <div class="inv-info-value text-uppercase">
                            {{ $purchase->vendor->name ?? $purchase->vendor_name ?? 'Local Market Supplier' }}
                        </div>
                        <div class="inv-info-sub">Phone: <strong>{{ $purchase->vendor->phone ?? 'Walk-In Market' }}</strong></div>
                    @endif
                </div>

                {{-- Box 3: Destination Warehouse --}}
                <div class="inv-info-box">
                    <div class="inv-info-label">Destination Warehouse</div>
                    <div class="inv-info-value">{{ $purchase->warehouse->warehouse_name ?? 'Branch Direct Display' }}</div>
                    <div class="inv-info-sub">{{ $purchase->warehouse->location ?? 'Branch Inventory' }}</div>
                </div>
            </div>

            {{-- MAIN ITEMS TABLE --}}
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th style="width: 45px; text-align: center;">#</th>
                        <th style="text-align: left;">Product Description</th>
                        <th style="text-align: center; width: 120px;">Packing</th>
                        <th style="text-align: center; width: 90px;">Qty</th>
                        <th style="text-align: right; width: 115px;">Unit Rate</th>
                        <th style="text-align: right; width: 95px;">Disc</th>
                        <th style="text-align: right; width: 135px;">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $groupedItems = $purchase->items->groupBy(function($item) {
                            return $item->product_id . '-' . $item->packing_type . '-' . $item->unit;
                        });
                        $srNo = 1;
                    @endphp
                    @foreach($groupedItems as $groupKey => $items)
                        @php
                            $first = $items->first();
                            $totalQty = $items->sum('qty');
                            $totalLine = $items->sum('line_total');
                            $totalDisc = $items->sum('item_discount');
                        @endphp
                        <tr>
                            <td class="text-center font-weight-bold">{{ $srNo++ }}</td>
                            <td>
                                <div class="item-title">{{ $first->product->item_name ?? 'N/A' }}</div>
                                @php $brandText = $first->product->brand_name ?? $first->product->brand->name ?? ''; @endphp
                                @if(!empty($brandText))
                                    <div class="item-brand">{{ $brandText }}</div>
                                @endif

                                @if($items->count() > 1 || ($items->count() == 1 && $first->color))
                                    <div class="mt-1 d-flex flex-wrap gap-1">
                                        @foreach($items as $sub)
                                            @if($sub->color)
                                                <span class="inv-chip">
                                                    {{ strtoupper($sub->color) }}: {{ (float)$sub->qty }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="inv-chip">{{ strtoupper($first->packing_type ?? 'Standard') }}</span>
                                @if($first->packing_qty > 0)
                                    <div class="mt-1" style="font-size: 11px; font-weight: 700;">{{ (float)$first->packing_qty }} x {{ (float)$first->item_per_piece }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="font-weight-bold" style="font-size: 15px;">{{ (float)$totalQty }}</div>
                                @if(!empty($first->unit))
                                    <div class="text-uppercase" style="font-size: 10px; font-weight: 700;">{{ $first->unit }}</div>
                                @endif
                            </td>
                            <td class="text-end font-weight-bold">Rs. {{ number_format($first->price, 2) }}</td>
                            <td class="text-end font-weight-bold" style="color: {{ $totalDisc > 0 ? '#b91c1c' : '#000' }};">
                                {{ $totalDisc > 0 ? '-Rs. ' . number_format($totalDisc, 2) : '0.00' }}
                            </td>
                            <td class="text-end font-weight-bold" style="font-size: 15px;">
                                Rs. {{ number_format($totalLine, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end text-uppercase" style="font-size: 12.5px;">
                            Total Items: {{ $srNo - 1 }}
                        </td>
                        <td class="text-center" style="font-size: 15px;">
                            {{ (float)$purchase->items->sum('qty') }}
                        </td>
                        <td></td>
                        <td class="text-end" style="color: {{ $purchase->items->sum('item_discount') > 0 ? '#b91c1c' : '#000' }};">
                            @php $sumDisc = $purchase->items->sum('item_discount'); @endphp
                            {{ $sumDisc > 0 ? '-Rs. ' . number_format($sumDisc, 2) : '0.00' }}
                        </td>
                        <td class="text-end" style="font-size: 15px;">
                            Rs. {{ number_format($purchase->items->sum('line_total'), 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>

            {{-- SUMMARY & PAYMENT DETAILS SECTION (Sale Invoice Style) --}}
            <div class="inv-summary-flex">
                {{-- LEFT: FINANCIAL TOTALS TABLE --}}
                <div class="inv-summary-left">
                    <table class="summary-table">
                        <tr>
                            <td style="background: #fafafa; width: 48%;">Subtotal Amount</td>
                            <td style="text-align: right; width: 52%; font-weight: 800; color: #000;">Rs. {{ number_format($purchase->subtotal, 2) }}</td>
                        </tr>
                        @if($purchase->extra_cost > 0)
                            <tr>
                                <td style="background: #fafafa;">Extra Charges (+)</td>
                                <td style="text-align: right; font-weight: 800; color: #000;">+Rs. {{ number_format($purchase->extra_cost, 2) }}</td>
                            </tr>
                        @endif
                        @if($purchase->discount > 0)
                            <tr>
                                <td style="background: #fafafa; color: #b91c1c;">Invoice Discount (-)</td>
                                <td style="text-align: right; font-weight: 800; color: #b91c1c;">-Rs. {{ number_format($purchase->discount, 2) }}</td>
                            </tr>
                        @endif
                        <tr style="background: #fafafa;">
                            <td style="font-weight: 800;">Net Payable</td>
                            <td style="text-align: right; font-weight: 800; color: #000;">Rs. {{ number_format($purchase->net_amount, 2) }}</td>
                        </tr>
                        <tr style="background: #f0fdf4;">
                            <td style="color: #166534; font-weight: 800;">Total Paid</td>
                            <td style="text-align: right; font-weight: 800; color: #166534;">Rs. {{ number_format($purchase->paid_amount, 2) }}</td>
                        </tr>
                        @if($purchase->due_amount > 0)
                            <tr style="background: #fef2f2;">
                                <td style="font-weight: 800; color: #b91c1c;">Due Balance</td>
                                <td style="text-align: right; font-weight: 800; color: #b91c1c;">Rs. {{ number_format($purchase->due_amount, 2) }}</td>
                            </tr>
                        @else
                            <tr style="background: #f0fdf4;">
                                <td style="font-weight: 800; color: #166534;">Due Balance</td>
                                <td style="text-align: right; font-weight: 800; color: #166534;">Rs. 0.00 (Settled)</td>
                            </tr>
                        @endif
                    </table>
                </div>

                {{-- RIGHT: PAYMENT DETAILS, NOTES & AMOUNT IN WORDS --}}
                <div class="inv-summary-right">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="payment-remarks-title">Payment Details:</span>
                        <div class="d-flex align-items-center gap-2">
                            @if($purchase->due_amount > 0)
                                <button type="button" class="btn btn-xs btn-outline-dark font-weight-bold no-print" style="font-size: 10.5px; padding: 2px 8px; border-radius: 4px;" data-bs-toggle="modal" data-bs-target="#payInvoiceModal">
                                    <i class="fas fa-plus-circle me-1"></i> Add Payment
                                </button>
                            @endif
                            @if($purchase->due_amount <= 0)
                                <span class="badge paid-badge" style="background: #166534; color: #fff;">PAID IN FULL</span>
                            @elseif($purchase->paid_amount > 0)
                                <span class="badge paid-badge" style="background: #d97706; color: #fff;">PARTIAL PAID</span>
                            @else
                                <span class="badge paid-badge" style="background: #b91c1c; color: #fff;">UNPAID</span>
                            @endif
                        </div>
                    </div>
                    <div class="payment-remarks-line"></div>

                    @if(!empty($paymentHistory) && count($paymentHistory) > 0)
                        <table class="payment-history-table">
                            <thead>
                                <tr>
                                    <th>Voucher #</th>
                                    <th>Date</th>
                                    <th>Paid From Account</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($paymentHistory as $pay)
                                    <tr>
                                        <td>{{ $pay['voucher_no'] }}</td>
                                        <td>{{ \Carbon\Carbon::parse($pay['date'])->format('d M, Y') }}</td>
                                        <td>{{ $pay['account_name'] }}</td>
                                        <td class="text-end">Rs. {{ number_format($pay['amount'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-uppercase" style="font-size: 11px;">Total Settled</td>
                                    <td class="text-end">Rs. {{ number_format($purchase->paid_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    @elseif($purchase->paid_amount > 0)
                        <div class="d-flex justify-content-between align-items-center py-1 px-1 mb-2" style="border-bottom: 1px dashed #000; font-size: 13.5px; font-weight: 700;">
                            <span style="color: #166534;">&#10004; Initial Paid Settlement:</span>
                            <span>Rs. {{ number_format($purchase->paid_amount, 2) }}</span>
                        </div>
                    @else
                        <div class="mb-2" style="font-size: 12.5px; font-weight: 600; color: #334155;">
                            No payment recorded yet for this invoice.
                            <strong style="color: #b91c1c;">Rs. {{ number_format($purchase->due_amount, 2) }}</strong> remains outstanding.
                        </div>
                    @endif

                    <div class="inv-note-inline">
                        <strong>Remarks / Terms:</strong>
                        <span>{{ $purchase->note ?? 'No additional remarks entered for this invoice.' }}</span>
                    </div>

                    <div class="amount-in-words">
                        {{ $purchase->amountInWords() }}
                    </div>
                </div>
            </div>

            {{-- Signature Lines --}}
            <div class="inv-sig-section">
                <div class="inv-sig-line">Purchase Officer</div>
                <div class="inv-sig-line">Warehouse Receiver</div>
                <div class="inv-sig-line">Accounts Verified</div>
            </div>

        </div>
    </div>
</div>

{{-- Record Payment Modal --}}
@if($purchase->due_amount > 0)
<div class="modal fade no-print" id="payInvoiceModal" tabindex="-1" aria-labelledby="payInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0" style="border-radius: 10px; overflow: hidden;">
            <div class="modal-header bg-dark text-white" style="border-bottom: 2px solid #000;">
                <h5 class="modal-title font-weight-bold" id="payInvoiceModalLabel" style="font-size: 15px;">
                    <i class="fas fa-hand-holding-usd me-2 text-warning"></i> Record Payment for Invoice #{{ $purchase->invoice_no }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="payInvoiceForm" action="{{ route('purchase.pay', $purchase->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4" style="background: #f8fafc;">
                    {{-- Summary strip --}}
                    <div class="p-3 mb-3 rounded border bg-white d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted text-uppercase" style="font-size: 10px; font-weight: 700;">Party / Supplier</div>
                            <div class="font-weight-bold text-dark">{{ $purchase->customer ? ('👤 ' . $purchase->customer->customer_name) : ($purchase->vendor->name ?? $purchase->vendor_name ?? 'Local Supplier') }}</div>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted text-uppercase" style="font-size: 10px; font-weight: 700;">Outstanding Due</div>
                            <div class="font-weight-bold text-danger font-monospace" style="font-size: 15px;">
                                Rs. {{ number_format($purchase->due_amount, 2) }}
                            </div>
                        </div>
                    </div>

                    {{-- Account Select --}}
                    <div class="mb-3">
                        <label class="form-label font-weight-bold small text-dark">
                            <i class="fas fa-wallet text-primary me-1"></i> Payment Account (Cash / Bank) <span class="text-danger">*</span>
                        </label>
                        <select name="account_id" id="modal_account_id" class="form-select form-select-sm" required style="border-radius: 6px;">
                            <option value="" disabled selected>-- Select Source Account --</option>
                            @foreach($bankAccounts as $acc)
                                <option value="{{ $acc->id }}">
                                    {{ $acc->title }} ({{ $acc->head->name ?? $acc->head->title ?? 'Account' }}) — Available: Rs. {{ number_format($acc->closing_balance ?? $acc->balance ?? 0, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Amount --}}
                    <div class="mb-3">
                        <label class="form-label font-weight-bold small text-dark">
                            <i class="fas fa-money-bill-wave text-success me-1"></i> Payment Amount (Rs.) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text font-weight-bold bg-white">Rs.</span>
                            <input type="number" step="0.01" min="0.01" max="{{ $purchase->due_amount }}" name="amount" id="modal_amount" value="{{ (float)$purchase->due_amount }}" class="form-control form-control-sm font-monospace font-weight-bold" required style="border-radius: 0 6px 6px 0;">
                        </div>
                        <div class="form-text small text-muted" style="font-size: 11px;">
                            Max allowed: Rs. {{ number_format($purchase->due_amount, 2) }}. Supports partial payment.
                        </div>
                    </div>

                    {{-- Payment Date --}}
                    <div class="mb-3">
                        <label class="form-label font-weight-bold small text-dark">
                            <i class="fas fa-calendar-alt text-info me-1"></i> Payment Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="date" id="modal_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required style="border-radius: 6px;">
                    </div>

                    {{-- Remarks / Note --}}
                    <div class="mb-2">
                        <label class="form-label font-weight-bold small text-dark">
                            <i class="fas fa-sticky-note text-secondary me-1"></i> Note / Remarks
                        </label>
                        <input type="text" name="note" id="modal_note" placeholder="e.g. Paid via Cheque / Cash slip #..." class="form-control form-control-sm" style="border-radius: 6px;">
                    </div>
                </div>
                <div class="modal-footer bg-white border-top">
                    <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" data-bs-dismiss="modal" style="border-radius: 6px;">Cancel</button>
                    <button type="submit" id="btnSubmitPayment" class="btn btn-sm btn-success font-weight-bold px-3" style="border-radius: 6px;">
                        <i class="fas fa-check-circle me-1"></i> Save & Confirm Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    // AJAX payment submission
    $('#payInvoiceForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const submitBtn = $('#btnSubmitPayment');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Processing...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                const modalEl = document.getElementById('payInvoiceModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                } else {
                    $('#payInvoiceModal').modal('hide');
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Payment Recorded!',
                    text: response.success || 'Payment successfully recorded.',
                    timer: 1600,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Save & Confirm Payment');
                let err = 'An error occurred while saving payment.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    err = xhr.responseJSON.error;
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    err = xhr.responseJSON.message;
                }
                Swal.fire('Error', err, 'error');
            }
        });
    });

    function exportPDF() {
        Swal.fire({
            title: 'Generating PDF...',
            text: 'Preparing purchase invoice PDF.',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        const element = document.getElementById('pi-content');
        const opt = {
            margin: [0.2, 0.2, 0.2, 0.2],
            filename: 'Purchase_Invoice_{{ $purchase->invoice_no }}.pdf',
            image: { type: 'jpeg', quality: 1.0 },
            html2canvas: { scale: 3, useCORS: true, letterRendering: true },
            jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(element).save().then(() => {
            Swal.close();
        });
    }

    function shareWhatsApp() {
        Swal.fire({
            title: 'Preparing Share...',
            text: 'Generating PDF for WhatsApp.',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        const element = document.getElementById('pi-content');
        const opt = {
            margin: [0.1, 0.1, 0.1, 0.1],
            filename: 'Purchase_Invoice_{{ $purchase->invoice_no }}.pdf',
            image: { type: 'jpeg', quality: 1.0 },
            html2canvas: { scale: 2, useCORS: true },
            jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(element).outputPdf('blob').then((pdfBlob) => {
            const file = new File([pdfBlob], opt.filename, { type: 'application/pdf' });
            
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                navigator.share({
                    title: 'Purchase Invoice',
                    text: 'Please find attached Purchase Invoice #{{ $purchase->invoice_no }}.',
                    files: [file]
                }).then(() => Swal.close())
                .catch(() => fallbackWaShare(pdfBlob, opt.filename));
            } else {
                fallbackWaShare(pdfBlob, opt.filename);
            }
        });
    }

    function fallbackWaShare(pdfBlob, filename) {
        Swal.fire({
            icon: 'info',
            title: 'Share via WhatsApp',
            text: 'PDF generated. Downloading now, then WhatsApp will open to attach.',
            confirmButtonText: 'Download & Open WA'
        }).then(() => {
            const url = URL.createObjectURL(pdfBlob);
            const a = document.createElement('a');
            a.href = url; a.download = filename;
            document.body.appendChild(a); a.click(); document.body.removeChild(a);
            
            const msg = "*Purchase Invoice #{{ $purchase->invoice_no }}*\nGenerated via Ameen & Sons Corporate ERP.";
            window.open("https://wa.me/?text=" + encodeURIComponent(msg), '_blank');
        });
    }
</script>
@endsection
