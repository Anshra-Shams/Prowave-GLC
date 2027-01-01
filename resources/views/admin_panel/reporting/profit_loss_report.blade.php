@extends('admin_panel.layout.app')

@section('content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="container-fluid">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h4 class="mb-0 fw-bold">
                        <i class="fas fa-chart-line text-primary me-2"></i>Profit &amp; Loss Report
                    </h4>
                    <small class="text-muted">Overall P&amp;L summary and Product-wise Profit &amp; Loss breakdown</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="btnPrintPl" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-print me-1"></i> Print
                    </button>
                </div>
            </div>

            {{-- Filters --}}
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        @if($isSuper)
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Branch</label>
                            <select id="plBranch" class="form-select">
                                <option value="all">All Branches</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">From Date</label>
                            <input type="date" id="plDateFrom" class="form-control" value="{{ date('Y-m-01') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label fw-semibold">To Date</label>
                            <input type="date" id="plDateTo" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Product (Optional)</label>
                            <select id="plProduct" class="form-select select2-product">
                                <option value="all">All Products</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}">{{ $p->item_code ? $p->item_code . ' - ' : '' }}{{ $p->item_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="button" id="btnFetchPl" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> Generate
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Overall Summary Cards --}}
            <div class="row g-3 mb-3">
                <div class="col-md-3 col-sm-6">
                    <div class="card border-start border-primary border-4 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold">Net Revenue</div>
                            <h4 class="fw-bold mb-0 text-primary" id="sumNetRevenue">0.00</h4>
                            <small class="text-muted">Gross: <span id="sumGrossSales">0.00</span> | Returns: <span id="sumReturns">0.00</span></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-start border-warning border-4 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold">Cost of Goods Sold (COGS)</div>
                            <h4 class="fw-bold mb-0 text-warning" id="sumCogs">0.00</h4>
                            <small class="text-muted">Discounts: <span id="sumDiscounts">0.00</span></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-start border-info border-4 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold">Gross Profit</div>
                            <h4 class="fw-bold mb-0 text-info" id="sumGrossProfit">0.00</h4>
                            <small class="text-muted">Margin: <span id="sumGrossMargin">0%</span></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-start border-success border-4 shadow-sm h-100" id="netProfitCard">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold">Net Profit / (Loss)</div>
                            <h4 class="fw-bold mb-0 text-success" id="sumNetProfit">0.00</h4>
                            <small class="text-muted">Expenses: <span id="sumExpenses">0.00</span> | Margin: <span id="sumNetMargin">0%</span></small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Product-wise Profit & Loss Table --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-boxes me-1 text-primary"></i> Product-wise Profit &amp; Loss
                    </h6>
                    <input type="text" id="plSearchBox" class="form-control form-control-sm" style="max-width: 260px;" placeholder="Quick search product...">
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle mb-0" id="plProductTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Code</th>
                                    <th>Product Name</th>
                                    <th class="text-end">Sold Qty</th>
                                    <th class="text-end">Return Qty</th>
                                    <th class="text-end">Avg Sell Price</th>
                                    <th class="text-end">Unit Cost</th>
                                    <th class="text-end">Gross Sales</th>
                                    <th class="text-end">Discount</th>
                                    <th class="text-end">Net Sales</th>
                                    <th class="text-end">Total Cost</th>
                                    <th class="text-end">Profit / (Loss)</th>
                                    <th class="text-end">Margin %</th>
                                </tr>
                            </thead>
                            <tbody id="plTableBody">
                                <tr>
                                    <td colspan="13" class="text-center text-muted py-4">Loading...</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light fw-bold" id="plTableFoot" style="display:none;">
                                <tr>
                                    <td colspan="3" class="text-end">Total:</td>
                                    <td class="text-end" id="ftSoldQty">0</td>
                                    <td class="text-end text-danger" id="ftReturnQty">0</td>
                                    <td class="text-end">-</td>
                                    <td class="text-end">-</td>
                                    <td class="text-end" id="ftGross">0.00</td>
                                    <td class="text-end" id="ftDiscount">0.00</td>
                                    <td class="text-end" id="ftNetSales">0.00</td>
                                    <td class="text-end" id="ftCost">0.00</td>
                                    <td class="text-end" id="ftProfit">0.00</td>
                                    <td class="text-end" id="ftMargin">0%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function () {
    if ($.fn.select2) {
        $('.select2-product').select2({ width: '100%' });
    }

    function fmt(n) {
        return Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    let allProducts = [];

    function renderTable(rows) {
        const tbody = $('#plTableBody');
        const tfoot = $('#plTableFoot');
        tbody.empty();

        if (!rows || rows.length === 0) {
            tbody.html('<tr><td colspan="13" class="text-center text-muted py-4">No sales found for the selected filters.</td></tr>');
            tfoot.hide();
            return;
        }

        let tSoldQty = 0, tRetQty = 0, tGross = 0, tDisc = 0, tNet = 0, tCost = 0, tProfit = 0;

        rows.forEach((r, idx) => {
            tSoldQty += Number(r.sold_qty || 0);
            tRetQty  += Number(r.return_qty || 0);
            tGross   += Number(r.gross_sales || 0);
            tDisc    += Number(r.item_discount || 0);
            tNet     += Number(r.net_sales || 0);
            tCost    += Number(r.total_cost || 0);
            tProfit  += Number(r.profit || 0);

            const profitClass = r.profit >= 0 ? 'text-success fw-bold' : 'text-danger fw-bold';
            const badgeClass  = r.margin >= 0 ? 'bg-success' : 'bg-danger';

            tbody.append(`
                <tr>
                    <td>${idx + 1}</td>
                    <td><code>${r.item_code}</code></td>
                    <td>${r.item_name}</td>
                    <td class="text-end">${Number(r.sold_qty || 0).toLocaleString()}</td>
                    <td class="text-end text-danger">${Number(r.return_qty || 0).toLocaleString()}</td>
                    <td class="text-end">${fmt(r.avg_sell)}</td>
                    <td class="text-end">${fmt(r.unit_cost)}</td>
                    <td class="text-end">${fmt(r.gross_sales)}</td>
                    <td class="text-end">${fmt(r.item_discount)}</td>
                    <td class="text-end">${fmt(r.net_sales)}</td>
                    <td class="text-end">${fmt(r.total_cost)}</td>
                    <td class="text-end ${profitClass}">${fmt(r.profit)}</td>
                    <td class="text-end"><span class="badge ${badgeClass}">${r.margin}%</span></td>
                </tr>
            `);
        });

        const totalMargin = tNet > 0 ? ((tProfit / tNet) * 100).toFixed(2) : '0.00';
        $('#ftSoldQty').text(tSoldQty.toLocaleString());
        $('#ftReturnQty').text(tRetQty.toLocaleString());
        $('#ftGross').text(fmt(tGross));
        $('#ftDiscount').text(fmt(tDisc));
        $('#ftNetSales').text(fmt(tNet));
        $('#ftCost').text(fmt(tCost));
        $('#ftProfit').text(fmt(tProfit)).removeClass('text-success text-danger').addClass(tProfit >= 0 ? 'text-success' : 'text-danger');
        $('#ftMargin').text(totalMargin + '%');
        tfoot.show();
    }

    function fetchProfitLoss() {
        $('#plTableBody').html('<tr><td colspan="12" class="text-center py-4"><i class="fas fa-spinner fa-spin me-2"></i>Calculating Profit &amp; Loss...</td></tr>');

        $.ajax({
            url: "{{ route('report.profit_loss.fetch') }}",
            method: 'GET',
            data: {
                branch_id:  $('#plBranch').length ? $('#plBranch').val() : 'all',
                date_from:  $('#plDateFrom').val(),
                date_to:    $('#plDateTo').val(),
                product_id: $('#plProduct').val()
            },
            success: function (res) {
                const s = res.summary;
                $('#sumGrossSales').text(fmt(s.gross_sales));
                $('#sumReturns').text(fmt(s.sales_returns));
                $('#sumDiscounts').text(fmt(s.invoice_discounts));
                $('#sumNetRevenue').text(fmt(s.net_revenue));
                $('#sumCogs').text(fmt(s.total_cogs));
                $('#sumGrossProfit').text(fmt(s.gross_profit));
                $('#sumGrossMargin').text(s.gross_margin + '%');
                $('#sumExpenses').text(fmt(s.total_expenses));
                $('#sumNetProfit').text(fmt(s.net_profit))
                    .removeClass('text-success text-danger')
                    .addClass(s.net_profit >= 0 ? 'text-success' : 'text-danger');
                $('#sumNetMargin').text(s.net_margin + '%');

                allProducts = res.products || [];
                renderTable(allProducts);
            },
            error: function () {
                $('#plTableBody').html('<tr><td colspan="12" class="text-center text-danger py-4">Failed to load Profit &amp; Loss data.</td></tr>');
            }
        });
    }

    $('#btnFetchPl').on('click', fetchProfitLoss);

    $('#plSearchBox').on('keyup', function () {
        const q = $(this).val().toLowerCase().trim();
        if (!q) {
            renderTable(allProducts);
            return;
        }
        const filtered = allProducts.filter(r =>
            (r.item_name && r.item_name.toLowerCase().includes(q)) ||
            (r.item_code && r.item_code.toLowerCase().includes(q))
        );
        renderTable(filtered);
    });

    $('#btnPrintPl').on('click', function () {
        window.print();
    });

    fetchProfitLoss();
});
</script>
@endsection
