@extends(request()->has('embed') || request()->has('modal') ? 'admin_panel.layout.clean' : 'admin_panel.layout.app')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Naskh+Arabic:wght@500;600;700;800&family=Noto+Sans+Arabic:wght@500;600;700;800&family=Noto+Nastaliq+Urdu:wght@500;700&display=swap');

body {
    font-family: 'Inter', Arial, Helvetica, sans-serif;
    background: #f4f6f9;
    color: #000;
}

.invoice-wrapper {
    background: #fff;
    padding: 16px 22px;
    max-width: 980px;
    margin: 8px auto;
    border-radius: 6px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    color: #000;
}

.invoice-badge-box {
    border: 2px solid #000;
    border-radius: 6px;
    padding: 5px 14px;
    text-align: center;
    background: #fff;
    display: flex;
    align-items: center;
    gap: 10px;
}

.invoice-badge-title {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #000;
    line-height: 1;
    text-transform: uppercase;
}

.invoice-badge-inv {
    font-size: 16px;
    font-weight: 800;
    color: #000;
}

.invoice-badge-date {
    font-size: 15px;
    font-weight: 700;
    color: #000;
}

.header-divider {
    border-top: 2px dashed #000;
    margin: 6px 0 8px 0;
}

.pandi-box {
    font-size: 16px;
    font-weight: bold;
    color: #000;
    direction: rtl;
    text-align: right;
    padding: 4px 6px;
}

.pandi-label {
    font-family: 'Noto Naskh Arabic', 'Noto Sans Arabic', 'Noto Nastaliq Urdu', 'Tahoma', sans-serif;
    font-size: 17px;
    margin-left: 3px;
    font-weight: 700;
}

.pandi-line {
    border-bottom: 2px solid #000;
    display: inline-block;
    min-width: 160px;
    padding-right: 4px;
    font-weight: 700;
    font-size: 16px;
    text-align: right;
}

.customer-info-line {
    border: 2px solid #000;
    border-radius: 5px;
    padding: 8px 14px;
    font-size: 16px;
    font-weight: 800;
    color: #000;
    background: #fafafa;
    direction: rtl;
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 48px;
}

.customer-info-label {
    font-family: 'Noto Naskh Arabic', 'Noto Sans Arabic', 'Noto Nastaliq Urdu', 'Tahoma', sans-serif;
    font-size: 17px;
    font-weight: 700;
}

.invoice-table {
    width: 100%;
    border-collapse: collapse;
    border: 2px solid #000;
    margin-top: 8px;
}

.invoice-table th {
    border: 2px solid #000;
    padding: 6px 8px;
    text-align: center;
    font-family: 'Noto Naskh Arabic', 'Noto Sans Arabic', 'Noto Nastaliq Urdu', 'Tahoma', sans-serif;
    font-size: 18px;
    font-weight: 800;
    background: #f8fafc;
    color: #000;
    vertical-align: middle;
    line-height: 1.2;
}

.invoice-table td {
    border: 2px solid #000;
    padding: 6px 8px;
    font-size: 15px;
    color: #000;
    vertical-align: middle;
    line-height: 1.3;
}

.num-bold {
    font-weight: 800 !important;
    color: #000 !important;
    font-size: 15px !important;
}

.invoice-table.hide-rate .col-rate {
    display: none !important;
}
.invoice-table.hide-rate .col-desc-header {
    width: 58% !important;
}

.item-desc-eng {
    font-weight: 700;
    font-size: 13px;
    color: #000;
    display: block;
    line-height: 1.2;
    letter-spacing: 0.1px;
}

.item-desc-urdu {
    font-family: 'Noto Naskh Arabic', 'Noto Sans Arabic', 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', 'Tahoma', sans-serif !important;
    font-size: 21px !important;
    font-weight: 800 !important;
    color: #000 !important;
    display: block !important;
    text-align: right !important;
    direction: rtl !important;
    line-height: 1.5 !important;
}

.summary-table {
    width: 100%;
    border-collapse: collapse;
    border: 2px solid #000;
    font-size: 15px;
    font-weight: 700;
}

.summary-table td {
    padding: 6px 10px;
    border: 2px solid #000;
    line-height: 1.3;
    font-size: 15px;
}

.payment-remarks-title {
    font-size: 16px;
    font-weight: 800;
    color: #000;
    margin-bottom: 4px;
}

.paid-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.5px;
}

.payment-item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 6px;
    border-bottom: 1px dashed #cbd5e1;
    font-size: 14px;
    font-weight: 700;
}

.payment-remarks-line {
    border-top: 2px solid #000;
    margin-bottom: 6px;
    width: 100%;
}

.amount-in-words {
    font-size: 15px;
    font-weight: 800;
    color: #000;
    line-height: 1.4;
    background: #f8fafc;
    padding: 6px 12px;
    border-radius: 5px;
    border: 2px solid #000;
}

@media print {
    /* Hide top app navbar, header, footer, & action buttons */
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
    .navbar-toggler {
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
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color: #000000 !important;
    }
    
    .container-scroller,
    .main-content,
    .main-content-inner,
    .content-wrapper,
    .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
        background: #ffffff !important;
    }

    .invoice-wrapper {
        box-shadow: none !important;
        max-width: 100% !important;
        width: 100% !important;
        margin: 0 auto !important;
        padding: 12px 16px !important;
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
        -webkit-text-stroke: 0.3px #000000 !important;
    }

    .invoice-badge-inv {
        font-size: 17px !important;
        font-weight: 800 !important;
        color: #000000 !important;
        -webkit-text-stroke: 0.25px #000000 !important;
    }

    .invoice-badge-date {
        font-size: 16px !important;
        font-weight: 800 !important;
        color: #000000 !important;
        -webkit-text-stroke: 0.25px #000000 !important;
    }

    .header-divider {
        border-top: 2.5px dashed #000000 !important;
    }

    .customer-info-line {
        font-size: 17px !important;
        font-weight: 800 !important;
        padding: 8px 12px !important;
        min-height: 50px !important;
        border: 2.5px solid #000000 !important;
        background: #ffffff !important;
        color: #000000 !important;
    }

    .customer-info-line #customerNameDisplay {
        font-size: 20px !important;
        font-family: 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', 'Noto Naskh Arabic', sans-serif !important;
        font-weight: 800 !important;
        line-height: 2 !important;
        display: inline-block !important;
        vertical-align: middle !important;
        color: #000000 !important;
        -webkit-text-stroke: 0.35px #000000 !important;
    }

    .customer-info-label {
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #000000 !important;
        -webkit-text-stroke: 0.25px #000000 !important;
    }

    .pandi-box, .pandi-line {
        font-size: 17px !important;
        font-weight: 800 !important;
        color: #000000 !important;
    }

    .pandi-line {
        border-bottom: 2.5px solid #000000 !important;
    }

    .pandi-label {
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #000000 !important;
    }

    .invoice-table {
        border: 2.5px solid #000000 !important;
    }

    .invoice-table th {
        padding: 8px 10px !important;
        font-size: 20px !important;
        line-height: 1.3 !important;
        background-color: #ededed !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
        font-weight: 900 !important;
        -webkit-text-stroke: 0.3px #000000 !important;
    }

    .invoice-table td {
        padding: 8px 10px !important;
        font-size: 17px !important;
        line-height: 1.4 !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
        font-weight: 800 !important;
        -webkit-text-stroke: 0.25px #000000 !important;
    }

    .invoice-table.hide-rate .col-rate {
        display: none !important;
    }
    .invoice-table.hide-rate .col-desc-header {
        width: 58% !important;
    }

    .item-desc-eng {
        font-size: 15px !important;
        font-weight: 800 !important;
        color: #000000 !important;
        -webkit-text-stroke: 0.25px #000000 !important;
    }

    .item-desc-urdu {
        font-family: 'Noto Naskh Arabic', 'Noto Sans Arabic', 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', sans-serif !important;
        font-size: 24px !important;
        font-weight: 800 !important;
        color: #000000 !important;
        line-height: 1.5 !important;
        -webkit-text-stroke: 0.35px #000000 !important;
    }

    .summary-table {
        border: 2.5px solid #000000 !important;
    }

    .summary-table td,
    .summary-table tr td {
        padding: 8px 12px !important;
        font-size: 17px !important;
        line-height: 1.3 !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
        font-weight: 800 !important;
        -webkit-text-stroke: 0.25px #000000 !important;
    }

    .payment-remarks-title {
        font-size: 17px !important;
        font-weight: 800 !important;
        color: #000000 !important;
        -webkit-text-stroke: 0.25px #000000 !important;
    }

    .payment-remarks-line {
        border-top: 2.5px solid #000000 !important;
    }

    .paid-badge {
        border: 1.5px solid #000000 !important;
        color: #000000 !important;
        background: #ffffff !important;
        font-weight: 800 !important;
    }

    .payment-item-row {
        color: #000000 !important;
        border-bottom: 1.5px dashed #000000 !important;
    }

    .payment-item-row span,
    .payment-item-row strong {
        color: #000000 !important;
        font-weight: 800 !important;
        -webkit-text-stroke: 0.2px #000000 !important;
    }

    .amount-in-words {
        font-size: 16px !important;
        font-weight: 800 !important;
        padding: 8px 12px !important;
        color: #000000 !important;
        border: 2px solid #000000 !important;
        background: #ffffff !important;
        -webkit-text-stroke: 0.25px #000000 !important;
    }

    tr { page-break-inside: avoid; }
}
</style>

@php
if (!function_exists('invoiceNumberToWords')) {
    function invoiceNumberToWords($number) {
        $number = (float) $number;
        $fraction = round(($number - floor($number)) * 100);
        $number = floor($number);
        
        $words = [
            0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
            20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        ];

        if ($number == 0) {
            return 'Rs. Zero Only';
        }

        $convertThreeDigits = function($num) use ($words) {
            $str = '';
            if ($num >= 100) {
                $hundreds = (int)($num / 100);
                $str .= $words[$hundreds] . ' Hundred';
                $num %= 100;
                if ($num > 0) $str .= ' ';
            }
            if ($num > 0) {
                if ($num < 20) {
                    $str .= $words[$num];
                } else {
                    $tens = ((int)($num / 10)) * 10;
                    $units = $num % 10;
                    $str .= $words[$tens];
                    if ($units > 0) $str .= ' ' . $words[$units];
                }
            }
            return $str;
        };

        $res = '';
        if ($number >= 10000000) {
            $crores = (int)($number / 10000000);
            $res .= $convertThreeDigits($crores) . ' Crore ';
            $number %= 10000000;
        }
        if ($number >= 100000) {
            $lakhs = (int)($number / 100000);
            $res .= $convertThreeDigits($lakhs) . ' Lakh ';
            $number %= 100000;
        }
        if ($number >= 1000) {
            $thousands = (int)($number / 1000);
            $res .= $convertThreeDigits($thousands) . ' Thousand ';
            $number %= 1000;
        }
        if ($number > 0) {
            $res .= $convertThreeDigits($number);
        }

        $res = trim($res);
        if ($fraction > 0) {
            $res .= ' and ' . $convertThreeDigits($fraction) . ' Cents';
        }

        return 'Rs. ' . $res . ' Only';
    }
}

if (!function_exists('getUrduProductName')) {
    function getUrduProductName($item) {
        $product = $item->product ?? null;
        if ($product) {
            if (!empty(trim($product->item_name_urdu ?? ''))) return trim($product->item_name_urdu);
            if (!empty(trim($product->urdu_name ?? ''))) return trim($product->urdu_name);
            if (!empty(trim($product->name_urdu ?? ''))) return trim($product->name_urdu);
        }
        if (!empty(trim($item->item_name_urdu ?? ''))) return trim($item->item_name_urdu);
        if (!empty(trim($item->product_name_urdu ?? ''))) return trim($item->product_name_urdu);
        
        return trim($product->item_name ?? $item->product_name ?? $item->item_name ?? '');
    }
}

// Calculations
$grossTotal = 0;
if(isset($sale->saleItems)){
    foreach($sale->saleItems as $item){
        $grossTotal += (float)($item->amount ?? 0);
    }
}
if($grossTotal == 0 && isset($sale->sub_total1)){
    $grossTotal = (float)$sale->sub_total1;
}

$orderLevelDiscount = (float)($sale->discount_amount ?? 0);
$additionalDiscount = (float)($sale->additional_discount ?? 0);
$extraCharges = (float)($sale->extra_charges ?? 0);

$effectiveDiscount = ($orderLevelDiscount > 0 && $additionalDiscount > 0 && abs($orderLevelDiscount - $additionalDiscount) < 0.01) ? $additionalDiscount : ($orderLevelDiscount + $additionalDiscount);
$calculatedNet = max(0, $grossTotal - $effectiveDiscount + $extraCharges);
$netTotal = (float)($sale->total_net ?? 0);
if ($netTotal <= 0 || ($grossTotal > 0 && abs($netTotal - 999999.99) < 0.01) || ($grossTotal > 0 && $netTotal > $calculatedNet) || ($grossTotal > $netTotal && $effectiveDiscount == 0 && $extraCharges == 0)) {
    $netTotal = $calculatedNet;
}
$netTotal = max(0, $netTotal);

$totalReceived = 0;
if (!isset($receipts) || $receipts->isEmpty()) {
    $invBranchId = $sale->branch_id ?? null;
    $receipts = \App\Models\ReceiptsVoucher::with('Account')->where(function($q) use ($sale, $invBranchId) {
            $q->where('sale_id', $sale->id)
              ->orWhere(function($q2) use ($sale, $invBranchId) {
                  $q2->whereNull('sale_id')
                     ->where('reference_no', $sale->invoice_no);
                  if ($sale->customer_id) {
                      $q2->where('party_id', (string)$sale->customer_id);
                  }
                  if ($invBranchId) {
                      $q2->where('branch_id', $invBranchId);
                  }
              });
        })
        ->where(function($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'voided');
        })
        ->get();
}
$totalReceived = (float) $receipts->sum('total_amount');
if ($totalReceived <= 0) {
    $totalReceived = (float) $receipts->sum('amount');
}
if ($totalReceived <= 0 && isset($sale)) {
    $totalReceived = (float)(($sale->receipt1 ?? 0) + ($sale->receipt2 ?? 0));
}

$displayPrevious = 0;
$displayClosing = 0;
$isCreditCustomer = ($sale->party_type ?? '') === 'credit';

if($isCreditCustomer && isset($sale->customer)){
    // 1. Get the customer's true previous balance prior to this specific sale invoice (matching Customer Ledger & Sales List)
    try {
        $saleDateStr = \Carbon\Carbon::parse($sale->created_at)->toDateString();
        $rcInstance  = app(\App\Http\Controllers\ReportingController::class);
        $displayPrevious = (float) $rcInstance->getCustomerOpeningBalance((int)$sale->customer->id, $saleDateStr);

        // Add any earlier non-cancelled sales for this customer on the same date before this sale
        $sameDayPriorSales = \App\Models\Sale::with('saleItems')
            ->where('customer_id', $sale->customer->id)
            ->whereDate('created_at', $saleDateStr)
            ->where('id', '<', $sale->id)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', '!=', 'cancelled');
            })
            ->get();

        foreach ($sameDayPriorSales as $priorSale) {
            $pItemsSum = $priorSale->saleItems ? (float) $priorSale->saleItems->sum('amount') : 0.0;
            $pAddDisc  = (float) ($priorSale->additional_discount ?? 0);
            $pExtra    = (float) ($priorSale->extra_charges ?? 0);
            $pNet      = ($pItemsSum > 0) ? max(0, $pItemsSum - $pAddDisc + $pExtra) : (float) ($priorSale->total_net ?? 0);
            $displayPrevious += $pNet;
        }
    } catch (\Exception $e) {
        $saleLedger = \App\Models\CustomerLedger::where('customer_id', $sale->customer->id)
            ->where('reference_id', (string)$sale->id)
            ->where('transaction_type', 'Sale')
            ->first();

        if ($saleLedger) {
            $displayPrevious = floatval($saleLedger->previous_balance ?? 0);
        } elseif (isset($sale->previous_balance) && $sale->previous_balance !== null) {
            $displayPrevious = floatval($sale->previous_balance ?? 0);
        } else {
            $displayPrevious = floatval($sale->customer->opening_balance ?? 0);
        }
    }

    // 2. Per-invoice closing balance for display
    $displayClosing = ($netTotal + $displayPrevious) - $totalReceived;
} else {
    $displayClosing = ($netTotal + $displayPrevious) - $totalReceived;
}

$grandTotal = $netTotal + $displayPrevious;
// Always per-invoice: Grand Total - Total Received (shows Cr when overpaid)
$balanceDue = $grandTotal - $totalReceived;
@endphp

<div class="container-fluid mt-3">

    {{-- ACTION BUTTONS --}}
    <div class="text-end mb-3 no-print d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary shadow-sm" data-bs-toggle="modal" data-bs-target="#nameFormatModal" data-toggle="modal" data-target="#nameFormatModal" style="background: #fff;" title="Customer Name & Pcs Display Setting">
            <i class="fas fa-cog me-1 text-primary"></i> Display Style
        </button>
        <button type="button" onclick="shareWhatsApp()" class="btn btn-outline-success shadow-sm" style="border-color:#25D366; color:#25D366; background: #fff;">
            <i class="fab fa-whatsapp me-1"></i> WhatsApp
        </button>
        <button type="button" onclick="showExportOptions()" class="btn btn-outline-info shadow-sm" style="background: #fff;">
            <i class="fas fa-download me-1"></i> Export
        </button>
        <button onclick="window.print()" class="btn btn-dark px-4 shadow-sm">
            🖨️ Print Invoice
        </button>
        <button onclick="window.open('{{ url('sale/print2') }}/{{ $sale->id }}', '_blank')" class="btn btn-primary px-4 shadow-sm">
            🧾 Thermal
        </button>
    </div>

    <div class="invoice-wrapper" id="invoiceContent">

        @php
            $settings = $settings ?? \App\Models\SaleSetting::getSettings();
            $titleType = $settings->invoice_title_type ?? 'invoice';
            $noFormat = $settings->invoice_no_format ?? 'full';
            $rateFormat = $settings->invoice_price_rate_format ?? 'both';

            $titleDisplay = ($titleType === 'estimate') ? 'ESTIMATE BILL' : 'INVOICE';

            $fullInvDisplay = 'INV #: ' . ($sale->invoice_no ?? '');
            $numOnlyInv = preg_replace('/^[^0-9]+/', '', (string)($sale->invoice_no ?? ''));
            if ($numOnlyInv === '') {
                $numOnlyInv = (string)($sale->invoice_no ?? '');
            }
            $invNoDisplay = ($noFormat === 'number') ? $numOnlyInv : $fullInvDisplay;
        @endphp

        {{-- HEADER SECTION (Company details removed) --}}
        <div class="d-flex justify-content-between align-items-center">
            <div class="invoice-badge-title" id="invoiceTitleDisplay"
                 data-invoice="INVOICE"
                 data-estimate="ESTIMATE BILL">
                {{ $titleDisplay }}
            </div>
            <div class="invoice-badge-box">
                <span class="invoice-badge-inv" id="invoiceNoDisplay"
                      data-full="{{ $fullInvDisplay }}"
                      data-number="{{ $numOnlyInv }}">{{ $invNoDisplay }}</span>
                <span style="border-right: 1px solid #000; height: 14px; display: inline-block;"></span>
                <span class="invoice-badge-date">DATE: {{ $sale->created_at ? $sale->created_at->format('d M Y') : date('d M Y') }}</span>
            </div>
        </div>

        {{-- DASHED DIVIDER --}}
        <div class="header-divider"></div>

        {{-- INFO SECTION (ADDA & CUSTOMER DETAILS IN A SINGLE COMPACT LINE) --}}
        @php
            $nameFormat = $settings->invoice_customer_name_format ?? 'both';
            $pcsFormat = $settings->invoice_pcs_format ?? 'pcs';

            $custUrdu = $sale->customer->customer_name_ur ?? $sale->customer->name_urdu ?? $sale->customer_name_ur ?? '';
            $custEng = $sale->party_type === 'walking' ? ($sale->sub_customer ?? 'N/A') : ($sale->customer->customer_name ?? 'N/A');

            $formattedBoth = !empty($custUrdu) ? ($custUrdu . ($custEng !== 'N/A' && $custEng !== $custUrdu ? ' (' . $custEng . ')' : '')) : $custEng;
            $formattedUrdu = !empty($custUrdu) ? $custUrdu : $custEng;
            $formattedEng = ($custEng !== 'N/A' && !empty($custEng)) ? $custEng : (!empty($custUrdu) ? $custUrdu : 'N/A');

            if ($nameFormat === 'urdu') {
                $custDisplay = $formattedUrdu;
            } elseif ($nameFormat === 'english') {
                $custDisplay = $formattedEng;
            } else {
                $custDisplay = $formattedBoth;
            }
        @endphp
        <div class="d-flex justify-content-between align-items-center my-1">
            <div class="pandi-box">
                <span class="pandi-label">اڈا:</span>
                <span class="pandi-line">
                    {{ $sale->remarks ?? ($sale->address ?? '') }}
                </span>
            </div>

            <div class="customer-info-line">
                <span class="customer-info-label">نام خریدار:</span>
                <span id="customerNameDisplay"
                      data-both="{{ $formattedBoth }}"
                      data-urdu="{{ $formattedUrdu }}"
                      data-english="{{ $formattedEng }}"
                      style="font-weight: 800;
                             color: #000;
                             margin-left: 2px;
                             margin-right: 6px;
                             font-family: 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', 'Noto Naskh Arabic', 'Inter', sans-serif;
                             font-size: 20px;
                             line-height: 2;
                             display: inline-block;
                             vertical-align: middle;">
                    {{ $custDisplay }}
                </span>
                <span style="border-right: 1.5px solid #000; height: 12px; display: inline-block; margin: 0 4px;"></span>
                <span class="customer-info-label">فون نمبر:</span>
                <span style="font-weight: 800; color: #000; margin-left: 2px;">
                    {{ $sale->tel ?? ($sale->customer->mobile ?? 'N/A') }}
                </span>
            </div>
        </div>

        {{-- MAIN ITEMS TABLE --}}
        <table class="invoice-table {{ ($rateFormat ?? 'both') === 'price_only' ? 'hide-rate' : '' }}" id="invoiceItemsTable">
            <thead>
                <tr>
                    <th style="width: 13%;">رقم</th>
                    <th style="width: 11%;">قیمت</th>
                    <th class="col-rate" style="width: 11%;">ریٹ</th>
                    <th class="col-desc-header" style="width: 47%;">تفصیل</th>
                    <th style="width: 13%;">تعداد</th>
                    <th style="width: 5%;">سیریل</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->saleItems as $index => $item)
                @php
                    $qty = (float)($item->sales_qty ?? 0);
                    $rate = (float)($item->retail_price ?? $item->sales_price ?? 0);
                    $amt = (float)($item->amount ?? ($qty * $rate));
                    
                    $productEng = strtoupper($item->product->item_name ?? $item->product->product_name ?? 'N/A');
                    $productUrdu = getUrduProductName($item);

                    $ppp = (float)($item->product->piece_per_pack ?? 1);
                    $isCartonProd = $ppp > 1;
                    $isPcsUnit = (isset($item->sale_unit) && strtolower($item->sale_unit) === 'pcs');
                    $rawQtyFormatted = ((int)$qty == $qty ? (int)$qty : number_format($qty, 2));

                    if ($isPcsUnit) {
                        $qtyDisplay = ($pcsFormat === 'number') ? $rawQtyFormatted : ($rawQtyFormatted . ' Pcs');
                        $unitPrice = $qty > 0 ? ($amt / $qty) : $rate;
                    } elseif ($isCartonProd) {
                        $totalPieces = \App\Models\Product::parseCartonQtyToPieces($qty, $ppp, $item->sale_unit ?? null);
                        $qtyDisplay = \App\Models\Product::formatCartonPieces($totalPieces, $ppp, $item->product->unit?->name ?? 'Ctn');
                        
                        $grossAmt = \App\Models\Product::calculateCartonLineTotal($qty, $rate, $ppp, $item->sale_unit ?? null);
                        $discAmt = (float)($item->discount_amount ?? 0);
                        if ($grossAmt > 0 && $discAmt > 0) {
                            $unitPrice = $rate * (($grossAmt - $discAmt) / $grossAmt);
                        } else {
                            $unitPrice = $rate;
                        }
                    } else {
                        $qtyDisplay = ((int)$qty == $qty ? (int)$qty : number_format($qty, 2));
                        $unitPrice = $qty > 0 ? ($amt / $qty) : $rate;
                    }
                    $hasDecimals = (round($rate, 2) != round($rate, 0)) 
                                || (round($unitPrice, 2) != round($unitPrice, 0)) 
                                || (round($amt, 2) != round($amt, 0));
                    $amtDisplay = $hasDecimals ? number_format($amt, 2) : number_format($amt, 0);
                    $unitPriceDisplay = $hasDecimals ? number_format($unitPrice, 2) : number_format($unitPrice, 0);
                    $rateDisplay = $hasDecimals ? number_format($rate, 2) : number_format($rate, 0);
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: 800; font-size: 15px; color: #000;">
                        {{ $amtDisplay }}
                    </td>
                    <td style="text-align: center; font-weight: 800; font-size: 15px; color: #000;">
                        {{ $unitPriceDisplay }}
                    </td>
                    <td class="col-rate" style="text-align: center; font-weight: 800; font-size: 15px; color: #000;">
                        {{ $rateDisplay }}
                    </td>
                    <td style="direction: rtl; text-align: right; padding: 6px 10px;">
                        <span class="item-desc-urdu">{{ !empty($productUrdu) ? $productUrdu : $productEng }}</span>
                    </td>
                    <td class="item-qty-col" data-is-pcs="{{ $isPcsUnit ? '1' : '0' }}" data-num="{{ $rawQtyFormatted }}" style="text-align: center; font-weight: 800; font-size: 15px; color: #000; white-space: nowrap;">
                        {{ $qtyDisplay }}
                    </td>
                    <td style="text-align: center; font-weight: 800; font-size: 15px; color: #000;">
                        {{ $index + 1 }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- SUMMARY & REMARKS SECTION --}}
        <div class="d-flex justify-content-between align-items-start mt-2" style="page-break-inside: avoid;">
            {{-- LEFT: TOTALS TABLE --}}
            <div style="width: 45%;">
                <table class="summary-table">
                    <tr>
                        <td style="background: #fafafa; width: 45%;">Subtotal</td>
                        <td style="text-align: right; width: 55%; font-weight: 800; color: #000;">Rs. {{ number_format($grossTotal > 0 ? $grossTotal : $netTotal, 2) }}</td>
                    </tr>
                    @if(isset($effectiveDiscount) && $effectiveDiscount > 0)
                    <tr>
                        <td style="background: #fafafa; color: #b91c1c;">Discount</td>
                        <td style="text-align: right; font-weight: 800; color: #b91c1c;">- Rs. {{ number_format($effectiveDiscount, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="background: #fafafa; font-weight: 700;">Net Bill</td>
                        <td style="text-align: right; font-weight: 800; color: #000;">Rs. {{ number_format($netTotal, 2) }}</td>
                    </tr>
                    @endif
                    @if($displayPrevious != 0)
                    <tr>
                        <td style="background: #fafafa;">Previous Balance</td>
                        <td style="text-align: right; font-weight: 800; color: #000;">Rs. {{ number_format($displayPrevious, 2) }}</td>
                    </tr>
                    @endif
                    <tr style="background: #fafafa;">
                        <td style="font-weight: 800;">Grand Total</td>
                        <td style="text-align: right; font-weight: 800; color: #000;">Rs. {{ number_format($grandTotal, 2) }}</td>
                    </tr>
                    <tr style="background: #f0fdf4;">
                        <td style="color: #166534; font-weight: 800;">Paid / Received</td>
                        <td style="text-align: right; font-weight: 800; color: #166534;">Rs. {{ number_format($totalReceived, 2) }}</td>
                    </tr>
                    <tr style="background: {{ $balanceDue > 0 ? '#fef2f2' : ($balanceDue < 0 ? '#f0fdf4' : '#ffffff') }};">
                        <td style="font-weight: 800; color: {{ $balanceDue > 0 ? '#b91c1c' : ($balanceDue < 0 ? '#166534' : '#000') }};">Balance Due</td>
                        <td style="text-align: right; font-weight: 800; color: {{ $balanceDue > 0 ? '#b91c1c' : ($balanceDue < 0 ? '#166534' : '#000') }};">Rs. {{ number_format($balanceDue, 2) }}{{ $isCreditCustomer ? ' Dr' : '' }}</td>
                    </tr>
                </table>
            </div>

            {{-- RIGHT: PAYMENT REMARKS & AMOUNT IN WORDS --}}
            <div style="width: 50%;">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="payment-remarks-title mb-0">Payment Details:</span>
                    @if($totalReceived >= $grandTotal && $grandTotal > 0)
                        <span class="badge paid-badge" style="background: #166534; color: #fff;">PAID IN FULL</span>
                    @elseif($totalReceived > 0)
                        <span class="badge paid-badge" style="background: #d97706; color: #fff;">PARTIAL PAID</span>
                    @else
                        <span class="badge paid-badge" style="background: #b91c1c; color: #fff;">UNPAID</span>
                    @endif
                </div>
                <div class="payment-remarks-line"></div>

                @if(isset($receipts) && $receipts->count() > 0)
                    <div style="margin-bottom: 6px;">
                        @foreach($receipts as $rcpt)
                            @php
                                $accTitle = optional($rcpt->Account)->title ?? optional($rcpt->AccountHead)->title ?? 'Cash / Bank';
                                $rcptAmt = (float)($rcpt->total_amount ?? $rcpt->amount ?? 0);
                            @endphp
                            <div class="payment-item-row">
                                <span>
                                    <span style="color: #166534;">✔ Received via </span>
                                    <strong style="color: #000;">{{ $accTitle }}</strong>
                                    @if(!empty($rcpt->receipt_date))
                                        <span style="font-size: 11px; color: #64748b; font-weight: 600;">({{ \Carbon\Carbon::parse($rcpt->receipt_date)->format('d M Y') }})</span>
                                    @endif
                                    :
                                </span>
                                <span style="font-weight: 800; color: #000;">Rs. {{ number_format($rcptAmt, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @elseif($totalReceived > 0)
                    <div class="payment-item-row" style="margin-bottom: 6px;">
                        <span style="color: #166534;">✔ Amount Received:</span>
                        <span style="font-weight: 800; color: #000;">Rs. {{ number_format($totalReceived, 2) }}</span>
                    </div>
                @endif

                @if(!empty($sale->remarks))
                    <div class="mb-2" style="font-size: 13px; font-weight: 600; color: #334155;">
                        <strong>Note:</strong> {{ $sale->remarks }}
                    </div>
                @endif

                <div class="amount-in-words mt-2">
                    {{ invoiceNumberToWords($grandTotal) }}
                </div>
            </div>
        </div>

    </div>
</div>

{{-- CUSTOMER NAME FORMAT MODAL --}}
<div class="modal fade no-print" id="nameFormatModal" tabindex="-1" role="dialog" aria-labelledby="nameFormatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fs-6 fw-bold mb-0" id="nameFormatModalLabel">
                    <i class="fas fa-sliders-h me-2 text-warning"></i> Invoice Display Style Settings
                </h5>
                <button type="button" class="btn-close btn-close-white text-white" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="filter: invert(1); background: none; border: 0; font-size: 20px;">✕</button>
            </div>
            <div class="modal-body p-4" style="background: #f8fafc; max-height: 75vh; overflow-y: auto;">
                <p class="text-muted small mb-2 fw-semibold">
                    <i class="fas fa-user-tag me-1 text-primary"></i> Customer Name Format / خریدار کا نام:
                </p>

                <div class="d-flex flex-column gap-2 mb-3">
                    <label class="d-flex align-items-center gap-3 p-2 bg-white rounded border shadow-sm" style="cursor: pointer;">
                        <input class="form-check-input mt-0" type="radio" name="name_format_choice" value="both" {{ ($nameFormat ?? 'both') === 'both' ? 'checked' : '' }} style="transform: scale(1.15);">
                        <div class="flex-grow-1">
                            <div class="fw-bold text-dark small">Both (Urdu + English)</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Example: <span class="fw-semibold text-primary">{{ $formattedBoth }}</span></div>
                        </div>
                    </label>

                    <label class="d-flex align-items-center gap-3 p-2 bg-white rounded border shadow-sm" style="cursor: pointer;">
                        <input class="form-check-input mt-0" type="radio" name="name_format_choice" value="urdu" {{ ($nameFormat ?? '') === 'urdu' ? 'checked' : '' }} style="transform: scale(1.15);">
                        <div class="flex-grow-1">
                            <div class="fw-bold text-dark small">Urdu Only (صرف اردو)</div>
                            <div class="text-muted" style="font-size: 0.75rem; font-family:'Noto Nastaliq Urdu',sans-serif;">Example: <span class="fw-semibold text-primary">{{ $formattedUrdu }}</span></div>
                        </div>
                    </label>

                    <label class="d-flex align-items-center gap-3 p-2 bg-white rounded border shadow-sm" style="cursor: pointer;">
                        <input class="form-check-input mt-0" type="radio" name="name_format_choice" value="english" {{ ($nameFormat ?? '') === 'english' ? 'checked' : '' }} style="transform: scale(1.15);">
                        <div class="flex-grow-1">
                            <div class="fw-bold text-dark small">English Only</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Example: <span class="fw-semibold text-primary">{{ $formattedEng }}</span></div>
                        </div>
                    </label>
                </div>

                <hr class="my-3">

                {{-- 2. PCS DISPLAY STYLE --}}
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 0.85rem;">
                        <i class="fas fa-boxes me-1 text-primary"></i> Pcs Display Style
                    </h6>
                </div>
                <p class="text-muted mb-2" style="font-size: 0.78rem;">
                    Pcs والی items کے ساتھ "Pcs" لکھا آئے یا صرف Quantity نمبر:
                </p>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded border shadow-sm h-100 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="pcs_format_choice" value="pcs" {{ ($pcsFormat ?? 'pcs') === 'pcs' ? 'checked' : '' }} style="transform: scale(1.1);">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.82rem;">With Unit (1 Pcs)</div>
                                <div class="text-muted" style="font-size: 0.73rem;">Ex: <span class="fw-semibold text-primary">1 Pcs</span></div>
                            </div>
                        </label>
                    </div>

                    <div class="col-6">
                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded border shadow-sm h-100 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="pcs_format_choice" value="number" {{ ($pcsFormat ?? '') === 'number' ? 'checked' : '' }} style="transform: scale(1.1);">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.82rem;">Number Only (1)</div>
                                <div class="text-muted" style="font-size: 0.73rem;">Ex: <span class="fw-semibold text-primary">1</span> (صرف نمبر)</div>
                            </div>
                        </label>
                    </div>
                </div>

                <hr class="my-3">

                {{-- 3. INVOICE TITLE (INVOICE vs ESTIMATE BILL) --}}
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 0.85rem;">
                        <i class="fas fa-file-invoice text-success me-1"></i> Invoice Title / بل ہیڈنگ
                    </h6>
                </div>
                <p class="text-muted mb-2" style="font-size: 0.78rem;">
                    انوائس کے اوپر ٹاپ ہیڈنگ "INVOICE" آئے یا "ESTIMATE BILL":
                </p>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded border shadow-sm h-100 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="invoice_title_choice" value="invoice" {{ ($titleType ?? 'invoice') === 'invoice' ? 'checked' : '' }} style="transform: scale(1.1);">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.82rem;">INVOICE</div>
                                <div class="text-muted" style="font-size: 0.73rem;">انوائس (Default)</div>
                            </div>
                        </label>
                    </div>

                    <div class="col-6">
                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded border shadow-sm h-100 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="invoice_title_choice" value="estimate" {{ ($titleType ?? '') === 'estimate' ? 'checked' : '' }} style="transform: scale(1.1);">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.82rem;">ESTIMATE BILL</div>
                                <div class="text-muted" style="font-size: 0.73rem;">تخمینہ بل (Estimate)</div>
                            </div>
                        </label>
                    </div>
                </div>

                <hr class="my-3">

                {{-- 4. INVOICE NUMBER FORMAT --}}
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 0.85rem;">
                        <i class="fas fa-hashtag text-info me-1"></i> Invoice Number Format / بل نمبر
                    </h6>
                </div>
                <p class="text-muted mb-2" style="font-size: 0.78rem;">
                    بل نمبر مکمل کوڈ کے ساتھ آئے یا صرف نمبر:
                </p>

                <div class="row g-2">
                    <div class="col-6">
                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded border shadow-sm h-100 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="invoice_no_format_choice" value="full" {{ ($noFormat ?? 'full') === 'full' ? 'checked' : '' }} style="transform: scale(1.1);">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.82rem;">INV #: {{ $sale->invoice_no }}</div>
                                <div class="text-muted" style="font-size: 0.73rem;">With Prefix (Default)</div>
                            </div>
                        </label>
                    </div>

                    <div class="col-6">
                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded border shadow-sm h-100 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="invoice_no_format_choice" value="number" {{ ($noFormat ?? '') === 'number' ? 'checked' : '' }} style="transform: scale(1.1);">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.82rem;">{{ $numOnlyInv }}</div>
                                <div class="text-muted" style="font-size: 0.73rem;">Number Only (صرف نمبر)</div>
                            </div>
                        </label>
                    </div>
                </div>

                <hr class="my-3">

                {{-- 5. PRICE & RATE DISPLAY STYLE (قیمت اور ریٹ) --}}
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 0.85rem;">
                        <i class="fas fa-tags text-warning me-1"></i> Price & Rate Display / قیمت اور ریٹ
                    </h6>
                </div>
                <p class="text-muted mb-2" style="font-size: 0.78rem;">
                    انوائس میں "قیمت" اور "ریٹ" دونوں کالم شو ہوں یا صرف "قیمت":
                </p>

                <div class="row g-2">
                    <div class="col-6">
                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded border shadow-sm h-100 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="price_rate_format_choice" value="both" {{ ($rateFormat ?? 'both') === 'both' ? 'checked' : '' }} style="transform: scale(1.1);">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.82rem;">Both (قیمت + ریٹ)</div>
                                <div class="text-muted" style="font-size: 0.73rem;">دونوں شو ہوں (Default)</div>
                            </div>
                        </label>
                    </div>

                    <div class="col-6">
                        <label class="d-flex align-items-center gap-2 p-2 bg-white rounded border shadow-sm h-100 mb-0" style="cursor: pointer;">
                            <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="price_rate_format_choice" value="price_only" {{ ($rateFormat ?? '') === 'price_only' ? 'checked' : '' }} style="transform: scale(1.1);">
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.82rem;">Price Only (صرف قیمت)</div>
                                <div class="text-muted" style="font-size: 0.73rem;">ریٹ کالم چھپ جائے گا</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 px-3 d-flex justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm px-4 fw-bold" id="btnSaveNameFormat">
                    <i class="fas fa-check-circle me-1"></i> Save & Apply
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
window.shareWhatsApp = function() {
    Swal.fire({
        title: 'Preparing WhatsApp Share...',
        text: 'Generating PDF document to share.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    var element = document.getElementById('invoiceContent');
    var opt = {
      margin:       [0.2, 0.2, 0.2, 0.2],
      filename:     'Sale_Invoice_{{ $sale->invoice_no }}.pdf',
      image:        { type: 'jpeg', quality: 0.98 },
      html2canvas:  { scale: 2, useCORS: true },
      jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).outputPdf('blob').then(function(pdfBlob) {
        var file = new File([pdfBlob], opt.filename, { type: 'application/pdf' });
        
        if (navigator.canShare && navigator.canShare({ files: [file] })) {
            navigator.share({
                title: 'Sale Invoice',
                text: 'Please find attached Sale Invoice #{{ $sale->invoice_no }}.',
                files: [file]
            }).then(() => {
                Swal.close();
            }).catch((error) => {
                fallbackWaShare(pdfBlob, opt.filename);
            });
        } else {
            fallbackWaShare(pdfBlob, opt.filename);
        }
    });
};

function fallbackWaShare(pdfBlob, filename) {
    Swal.fire({
        icon: 'info',
        title: 'Share PDF via WhatsApp',
        text: 'The PDF will be downloaded now. WhatsApp will open allowing you to choose any chat.',
        confirmButtonText: 'Download & Open WhatsApp'
    }).then(() => {
        var url = URL.createObjectURL(pdfBlob);
        var a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        
        var msg = "*Sale Invoice #{{ $sale->invoice_no }}*\nPlease find attached PDF document.";
        var waUrl = "https://wa.me/?text=" + encodeURIComponent(msg);
        window.open(waUrl, '_blank');
    });
}

window.showExportOptions = function() {
    Swal.fire({
        title: 'Export Sale Invoice',
        text: 'Choose your preferred export format:',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#dc3545',
        confirmButtonText: '<i class="fas fa-file-excel me-1"></i> Excel (CSV)',
        cancelButtonText: '<i class="fas fa-file-pdf me-1"></i> PDF',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            exportCSV();
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            exportPDF();
        }
    });
};

window.exportPDF = function() {
    Swal.fire({
        title: 'Generating PDF...',
        text: 'Please wait while your PDF is being prepared.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    var element = document.getElementById('invoiceContent');
    var opt = {
      margin:       [0.2, 0.2, 0.2, 0.2],
      filename:     'Sale_Invoice_{{ $sale->invoice_no }}.pdf',
      image:        { type: 'jpeg', quality: 0.98 },
      html2canvas:  { scale: 2, useCORS: true },
      jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save().then(function() {
        Swal.close();
    });
};

window.exportCSV = function () {
    var isRateHidden = $('#invoiceItemsTable').hasClass('hide-rate');
    var headerRow = isRateHidden
        ? ['رقم (Amount)', 'قیمت (Price)', 'تفصیل (Details)', 'تعداد (Qty)']
        : ['رقم (Amount)', 'قیمت (Price)', 'ریٹ (Rate)', 'تفصیل (Details)', 'تعداد (Qty)'];
    var rows = [headerRow];
    
    $('.invoice-table tbody tr').each(function () {
        var cells = [];
        $(this).find('td').each(function () {
            if ($(this).hasClass('col-rate') && isRateHidden) return;
            var text = $(this).text().trim().replace(/\s+/g, ' ').replace(/"/g, '""');
            cells.push('"' + text + '"');
        });
        if (cells.length) rows.push(cells);
    });
    
    rows.push([]);
    rows.push(['Grand Total', '', '', '', 'Rs. {{ number_format($grandTotal, 2) }}']);
    rows.push(['Paid / Received', '', '', '', 'Rs. {{ number_format($totalReceived, 2) }}']);
    rows.push(['Balance Due', '', '', '', 'Rs. {{ number_format($balanceDue, 2) }}']);

    var csv  = rows.map(function(r){return r.join(',');}).join('\n');
    var blob = new Blob(["\uFEFF" + csv], {type:'text/csv;charset=utf-8;'});
    var url  = URL.createObjectURL(blob);
    var a    = document.createElement('a');
    a.href   = url;
    a.download = 'Sale_Invoice_{{ $sale->invoice_no }}.csv';
    a.click();
};

$('#btnSaveNameFormat').on('click', function() {
    var $btn = $(this);
    var selectedFormat = $('input[name="name_format_choice"]:checked').val() || 'both';
    var selectedPcsFormat = $('input[name="pcs_format_choice"]:checked').val() || 'pcs';
    var selectedTitleType = $('input[name="invoice_title_choice"]:checked').val() || 'invoice';
    var selectedNoFormat = $('input[name="invoice_no_format_choice"]:checked').val() || 'full';
    var selectedPriceRateFormat = $('input[name="price_rate_format_choice"]:checked').val() || 'both';
    var originalHtml = $btn.html();

    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

    $.ajax({
        url: "{{ route('sale.settings.update-name-format') }}",
        type: 'POST',
        data: {
            format: selectedFormat,
            pcs_format: selectedPcsFormat,
            invoice_title_type: selectedTitleType,
            invoice_no_format: selectedNoFormat,
            invoice_price_rate_format: selectedPriceRateFormat,
            _token: "{{ csrf_token() }}"
        },
        dataType: 'json',
        success: function(res) {
            $btn.prop('disabled', false).html(originalHtml);

            // Update DOM immediately on invoice for customer name
            var $target = $('#customerNameDisplay');
            var newText = $target.attr('data-' + selectedFormat) || $target.data(selectedFormat);
            if (newText) {
                $target.text(newText);
            }

            // Update DOM immediately on invoice for Pcs items
            $('.item-qty-col[data-is-pcs="1"]').each(function() {
                var baseNum = $(this).attr('data-num') || $(this).data('num');
                if (selectedPcsFormat === 'number') {
                    $(this).text(baseNum);
                } else {
                    $(this).text(baseNum + ' Pcs');
                }
            });

            // Update DOM immediately on invoice for Title (INVOICE vs ESTIMATE BILL)
            var $titleTarget = $('#invoiceTitleDisplay');
            var newTitle = $titleTarget.attr('data-' + selectedTitleType) || (selectedTitleType === 'estimate' ? 'ESTIMATE BILL' : 'INVOICE');
            $titleTarget.text(newTitle);

            // Update DOM immediately on invoice for Invoice No (INV #: ... vs Number Only)
            var $invNoTarget = $('#invoiceNoDisplay');
            var newInvNo = $invNoTarget.attr('data-' + selectedNoFormat);
            if (newInvNo) {
                $invNoTarget.text(newInvNo);
            }

            // Update DOM immediately for Price & Rate columns
            if (selectedPriceRateFormat === 'price_only') {
                $('#invoiceItemsTable').addClass('hide-rate');
            } else {
                $('#invoiceItemsTable').removeClass('hide-rate');
            }

            // Close modal safely (supports BS4 & BS5)
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var modalEl = document.getElementById('nameFormatModal');
                var modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) {
                    modalInstance.hide();
                } else {
                    $('#nameFormatModal').modal('hide');
                }
            } else {
                $('#nameFormatModal').modal('hide');
            }

            // Friendly toast
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Display styles saved successfully!',
                    showConfirmButton: false,
                    timer: 2500
                });
            }
        },
        error: function(xhr) {
            $btn.prop('disabled', false).html(originalHtml);
            var errMsg = 'Unable to save setting. Please try again.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errMsg = xhr.responseJSON.message;
            }
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errMsg
                });
            } else {
                alert(errMsg);
            }
        }
    });
});
</script>
@endsection
