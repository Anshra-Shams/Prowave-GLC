@extends('admin_panel.layout.clean')

@section('title', 'Sale Return: ' . ($saleReturn->reference ?? ('RET-' . $saleReturn->id)))

@section('content')
<style>
    .sr-preview-wrapper {
        background: #fff;
        padding: 18px 24px;
        max-width: 920px;
        margin: 8px auto;
        border-radius: 6px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        color: #000;
        font-family: 'Inter', Arial, Helvetica, sans-serif;
    }

    .sr-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: 0.8px;
        color: #000;
        text-transform: uppercase;
        margin: 0;
    }

    .sr-badge-box {
        border: 2px solid #000;
        border-radius: 6px;
        padding: 5px 14px;
        background: #fff;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 800;
        font-size: 14px;
        color: #000;
    }

    .sr-divider {
        border-top: 2px dashed #000;
        margin: 10px 0 12px 0;
    }

    .sr-info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 12px;
    }

    .sr-info-box {
        border: 2px solid #000;
        border-radius: 5px;
        padding: 8px 12px;
        background: #fafafa;
        color: #000;
    }

    .sr-info-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        border-bottom: 1.5px solid #000;
        padding-bottom: 3px;
        margin-bottom: 5px;
    }

    .sr-info-value {
        font-size: 14.5px;
        font-weight: 800;
        color: #000;
    }

    .sr-info-sub {
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        margin-top: 2px;
    }

    .sr-table {
        width: 100%;
        border-collapse: collapse;
        border: 2px solid #000;
        margin-top: 6px;
    }

    .sr-table th {
        border: 2px solid #000;
        padding: 7px 8px;
        background: #f8fafc;
        color: #000;
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .sr-table td {
        border: 2px solid #000;
        padding: 6px 8px;
        font-size: 13.5px;
        color: #000;
        vertical-align: middle;
    }

    .sr-table tfoot td {
        border: 2px solid #000;
        padding: 7px 8px;
        background: #f8fafc;
        font-weight: 800;
        font-size: 14px;
    }

    .sr-summary-flex {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin-top: 12px;
    }

    .sr-summary-left { width: 45%; }
    .sr-summary-right { width: 52%; }

    .sr-summary-table {
        width: 100%;
        border-collapse: collapse;
        border: 2px solid #000;
        font-size: 14px;
        font-weight: 700;
    }

    .sr-summary-table td {
        padding: 6px 10px;
        border: 2px solid #000;
    }

    .sr-note-box {
        border: 1.5px dashed #000;
        border-radius: 5px;
        padding: 7px 10px;
        background: #fafafa;
        font-size: 12.5px;
        margin-bottom: 8px;
    }

    .sr-words-box {
        border: 2px solid #000;
        border-radius: 5px;
        background: #f8fafc;
        padding: 6px 12px;
        font-size: 13.5px;
        font-weight: 800;
    }

    @media (max-width: 768px) {
        .sr-info-grid { grid-template-columns: 1fr; }
        .sr-summary-flex { flex-direction: column; }
        .sr-summary-left, .sr-summary-right { width: 100%; }
    }

    @media print {
        .sr-preview-wrapper {
            box-shadow: none !important;
            margin: 0 !important;
            padding: 8px 12px !important;
            max-width: 100% !important;
        }
        @page {
            size: A4 portrait;
            margin: 8mm;
        }
    }
</style>

@php
    $products  = array_map('trim', explode(',', (string) ($saleReturn->product ?? '')));
    $codes     = array_map('trim', explode(',', (string) ($saleReturn->product_code ?? '')));
    $units     = array_map('trim', explode(',', (string) ($saleReturn->unit ?? '')));
    $prices    = array_map('trim', explode(',', (string) ($saleReturn->per_price ?? '')));
    $discounts = array_map('trim', explode(',', (string) ($saleReturn->per_discount ?? '')));
    $qtys      = array_map('trim', explode(',', (string) ($saleReturn->qty ?? '')));
    $totals    = array_map('trim', explode(',', (string) ($saleReturn->per_total ?? '')));

    $rowCount = max(count($products), count($qtys), count($prices));
    $customerName = $saleReturn->customerRelation->customer_name
        ?? ($saleReturn->customer ?: 'Walk-in Customer');
    $customerPhone = $saleReturn->customerRelation->mobile ?? 'N/A';
    $branchName = $saleReturn->branch->name ?? 'Main Branch';
    $branchAddress = $saleReturn->branch->address ?? '';
    $warehouseName = $saleReturn->warehouse->warehouse_name ?? 'Shop Stock / Direct';
    $refundType = strtoupper($saleReturn->refund_type ?? 'CREDIT');
    $refNo = $saleReturn->reference ?? ('RET-' . $saleReturn->id);
    $totalRefunded = isset($refundEntries) ? (float) $refundEntries->sum('credit') : (float) ($saleReturn->cash ?? 0);
    if ($totalRefunded <= 0) {
        $totalRefunded = (float) ($saleReturn->cash ?? 0);
    }
@endphp

@if(!request()->has('embed') && !request()->has('modal'))
<div class="d-flex justify-content-end mb-2 no-print" style="max-width: 920px; margin: 0 auto;">
    <button onclick="window.print()" class="btn btn-dark btn-sm fw-bold px-3">
        <i class="fas fa-print me-1"></i> Print Return Slip
    </button>
</div>
@endif

<div class="sr-preview-wrapper">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h1 class="sr-title">{{ !empty($saleReturn->is_direct) || empty($saleReturn->sale_id) ? 'DIRECT SALE RETURN' : 'SALE RETURN' }}</h1>
                <span class="badge bg-danger text-white" style="font-size: 11px; font-weight: 800;">
                    {{ $refundType }} RETURN
                </span>
            </div>
            <div class="mt-1" style="font-size: 12.5px; font-weight: 700;">
                {{ $branchName }}@if($branchAddress) &mdash; {{ $branchAddress }}@endif
            </div>
        </div>

        <div class="sr-badge-box">
            <span>REF #: {{ $refNo }}</span>
            <span style="border-right: 1.5px solid #000; height: 14px; display: inline-block;"></span>
            <span>DATE: {{ $saleReturn->created_at ? \Carbon\Carbon::parse($saleReturn->created_at)->format('d M Y') : date('d M Y') }}</span>
        </div>
    </div>

    <div class="sr-divider"></div>

    {{-- 3-Box Info --}}
    <div class="sr-info-grid">
        <div class="sr-info-box">
            <div class="sr-info-label">Return Details</div>
            <div class="sr-info-value">{{ $refNo }}</div>
            <div class="sr-info-sub">Date: <strong>{{ $saleReturn->created_at ? \Carbon\Carbon::parse($saleReturn->created_at)->format('d M, Y h:i A') : '-' }}</strong></div>
            <div class="sr-info-sub">Settlement: <strong>{{ $refundType }}</strong></div>
        </div>

        <div class="sr-info-box">
            <div class="sr-info-label">Customer</div>
            <div class="sr-info-value text-uppercase">{{ $customerName }}</div>
            <div class="sr-info-sub">Phone: <strong>{{ $customerPhone }}</strong></div>
        </div>

        <div class="sr-info-box">
            <div class="sr-info-label">Return Warehouse</div>
            <div class="sr-info-value">{{ $warehouseName }}</div>
            <div class="sr-info-sub">Total Items Qty: <strong>{{ (float) ($saleReturn->total_items ?? 0) }}</strong></div>
        </div>
    </div>

    {{-- Items Table --}}
    <table class="sr-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 45px;">#</th>
                <th class="text-start">Product Description</th>
                <th class="text-center" style="width: 85px;">Unit</th>
                <th class="text-center" style="width: 85px;">Qty</th>
                <th class="text-end" style="width: 110px;">Rate</th>
                <th class="text-end" style="width: 90px;">Disc</th>
                <th class="text-end" style="width: 125px;">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @php $sr = 1; @endphp
            @for($i = 0; $i < $rowCount; $i++)
                @php
                    $pName = $products[$i] ?? '';
                    $pCode = $codes[$i] ?? '';
                    $pUnit = $units[$i] ?? '-';
                    $pQty  = (float) ($qtys[$i] ?? 0);
                    $pRate = (float) ($prices[$i] ?? 0);
                    $pDisc = (float) ($discounts[$i] ?? 0);
                    $pTot  = isset($totals[$i]) && $totals[$i] !== '' ? (float) $totals[$i] : max(0, ($pQty * $pRate) - $pDisc);
                @endphp
                @if($pName !== '' || $pQty > 0)
                <tr>
                    <td class="text-center fw-bold">{{ $sr++ }}</td>
                    <td>
                        <div class="fw-bold">{{ $pName ?: 'N/A' }}</div>
                        @if($pCode !== '')
                            <div style="font-size: 11px; color: #475569; font-weight: 700;">Code: {{ $pCode }}</div>
                        @endif
                    </td>
                    <td class="text-center fw-bold">{{ $pUnit ?: '-' }}</td>
                    <td class="text-center fw-bold">{{ $pQty }}</td>
                    <td class="text-end fw-bold">Rs. {{ number_format($pRate, 2) }}</td>
                    <td class="text-end fw-bold" style="color: {{ $pDisc > 0 ? '#b91c1c' : '#000' }};">
                        {{ $pDisc > 0 ? '-Rs. ' . number_format($pDisc, 2) : '0.00' }}
                    </td>
                    <td class="text-end fw-bold">Rs. {{ number_format($pTot, 2) }}</td>
                </tr>
                @endif
            @endfor
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end text-uppercase" style="font-size: 12px;">Total Returned Qty:</td>
                <td class="text-center">{{ (float) ($saleReturn->total_items ?? 0) }}</td>
                <td colspan="2" class="text-end text-uppercase" style="font-size: 12px;">Net Return:</td>
                <td class="text-end">Rs. {{ number_format((float) ($saleReturn->total_net ?? 0), 2) }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- Summary Section --}}
    <div class="sr-summary-flex">
        <div class="sr-summary-left">
            <table class="sr-summary-table">
                <tr>
                    <td style="background: #fafafa; width: 50%;">Subtotal</td>
                    <td class="text-end">Rs. {{ number_format((float) ($saleReturn->total_bill_amount ?? $saleReturn->total_net ?? 0), 2) }}</td>
                </tr>
                @if((float) ($saleReturn->total_extradiscount ?? 0) > 0)
                <tr>
                    <td style="background: #fafafa; color: #b91c1c;">Extra Discount</td>
                    <td class="text-end" style="color: #b91c1c;">-Rs. {{ number_format((float) $saleReturn->total_extradiscount, 2) }}</td>
                </tr>
                @endif
                <tr style="background: #fef2f2;">
                    <td style="color: #b91c1c;">Net Return Credit</td>
                    <td class="text-end" style="color: #b91c1c;">Rs. {{ number_format((float) ($saleReturn->total_net ?? 0), 2) }}</td>
                </tr>
                <tr style="background: #f0fdf4;">
                    <td style="color: #166534;">Cash Refunded</td>
                    <td class="text-end" style="color: #166534;">Rs. {{ number_format($totalRefunded, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="sr-summary-right">
            <div style="font-size: 14px; font-weight: 800; border-bottom: 2px solid #000; padding-bottom: 3px; margin-bottom: 6px;">
                Settlement &amp; Refund Details
            </div>

            @if(isset($refundEntries) && $refundEntries->count() > 0)
                @foreach($refundEntries as $re)
                    <div class="d-flex justify-content-between py-1" style="border-bottom: 1px dashed #94a3b8; font-size: 13px; font-weight: 700;">
                        <span>{{ $re->entry_no ?? 'Refund' }} &mdash; {{ $re->account_title ?? 'Cash/Bank' }}</span>
                        <span>Rs. {{ number_format((float) ($re->credit ?? 0), 2) }}</span>
                    </div>
                @endforeach
                <div class="mb-2"></div>
            @elseif($refundType === 'CASH' && $totalRefunded > 0)
                <div class="mb-2" style="font-size: 13px; font-weight: 700; color: #166534;">
                    &#10004; Cash Refund Paid: Rs. {{ number_format($totalRefunded, 2) }}
                </div>
            @else
                <div class="mb-2" style="font-size: 13px; font-weight: 700;">
                    Credited to Customer Ledger Account.
                </div>
            @endif

            <div class="sr-note-box">
                <strong>Return Note:</strong>
                <span>{{ $saleReturn->return_note ?: 'No remarks entered.' }}</span>
            </div>

            @if(!empty($saleReturn->total_amount_Words))
                <div class="sr-words-box">
                    {{ $saleReturn->total_amount_Words }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
