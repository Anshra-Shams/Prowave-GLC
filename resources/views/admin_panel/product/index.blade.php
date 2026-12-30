@extends('admin_panel.layout.app')

@section('content')
@can('product.view')

<style>
    /* ─── Google Inter Font ─── */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    /* ─── Page & Table Base ─── */
    .product-page-wrap {
        font-family: 'Inter', 'Segoe UI', sans-serif;
        padding: 0;
    }

    /* ─── Card ─── */
    .product-card {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07), 0 1px 3px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .product-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }

    .product-card-header .header-left h5 {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .product-card-header .header-left h5 .icon-box {
        width: 32px; height: 32px;
        background: rgba(30,58,95,0.08);
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #1e3a5f;
        font-size: 14px;
    }

    .product-card-header .header-left small {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 2px;
        display: block;
    }

    /* ─── Add Product Button ─── */
    .btn-add-product {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 20px;
        border-radius: 8px;
        background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
        color: #fff;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 2px 8px rgba(30,58,95,0.3);
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-add-product:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(30,58,95,0.4);
        color: #fff;
        text-decoration: none;
    }

    /* ─── Preview Product Button ─── */
    .btn-preview-product {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 18px;
        border-radius: 8px;
        background: #ffffff;
        color: #1e3a5f;
        border: 1.5px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-preview-product:hover {
        background: #f8fafc;
        border-color: #1e3a5f;
        color: #1e3a5f;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(30,58,95,0.12);
        text-decoration: none;
    }

    /* ─── High-Contrast Direct Print Styles ─── */
    @media print {
        @page {
            size: auto;
            margin: 0mm !important;
        }

        .product-card-header, .dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate,
        .btn, .action-cell, th:last-child, td:last-child, th:first-child, td:first-child,
        .no-print, .main-footer, .footer, .rt_nav_header, .nav-bottom, .navbar, .header, .sidebar, .sidebar-menu, .header-area {
            display: none !important;
        }

        body, html, .main-content, .product-page-wrap, .container-fluid {
            background: #fff !important;
            color: #000 !important;
            padding: 0 !important;
            margin: 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .product-card {
            border: none !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        .dataTables_wrapper {
            padding: 0 !important;
        }

        #productTable {
            width: 100% !important;
            border-collapse: collapse !important;
            border: 2px solid #000000 !important;
            color: #000000 !important;
        }

        #productTable thead th {
            background: #f1f5f9 !important;
            color: #000000 !important;
            font-weight: 800 !important;
            font-size: 11px !important;
            border: 1.5px solid #000000 !important;
            padding: 8px 10px !important;
            text-transform: uppercase !important;
        }

        #productTable tbody td {
            border: 1.5px solid #334155 !important;
            color: #000000 !important;
            font-weight: 600 !important;
            font-size: 11px !important;
            padding: 7px 10px !important;
            vertical-align: middle !important;
            background: #ffffff !important;
        }
    }

    /* ─── DataTable Wrapper Padding ─── */
    .product-card .dataTables_wrapper {
        padding: 16px 24px 20px;
        font-family: 'Inter', sans-serif;
    }
    div.dataTables_wrapper div.dataTables_length select {
        width: 70px !important;
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 6px !important;
        padding: 4px 8px !important;
        font-size: 13px !important;
        font-family: 'Inter', sans-serif !important;
    }
    div.dataTables_wrapper div.dataTables_filter {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 8px !important;
        flex-wrap: wrap !important;
        float: right !important;
    }
    div.dataTables_wrapper div.dataTables_filter label {
        margin-bottom: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    div.dataTables_wrapper div.dataTables_filter input {
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
        font-family: 'Inter', sans-serif !important;
        height: 38px !important;
        min-width: 220px !important;
    }
    div.dataTables_wrapper div.dataTables_filter input:focus {
        border-color: #1e3a5f !important;
        box-shadow: 0 0 0 3px rgba(30,58,95,0.08) !important;
        outline: none !important;
    }
    .brand-filter-box {
        display: inline-flex;
        align-items: center;
        margin-right: 6px;
    }
    .brand-filter-box select:focus {
        border-color: #1e3a5f !important;
        box-shadow: 0 0 0 3px rgba(30,58,95,0.08) !important;
    }
    div.dataTables_wrapper div.dataTables_info {
        font-size: 12px !important;
        color: #94a3b8 !important;
        padding-top: 10px !important;
    }
    div.dataTables_wrapper div.dataTables_paginate .paginate_button.current {
        background: #1e3a5f !important;
        border-color: #1e3a5f !important;
        color: #fff !important;
        border-radius: 6px !important;
    }
    div.dataTables_wrapper div.dataTables_paginate .paginate_button:hover {
        background: #f1f5f9 !important;
        border-color: #e2e8f0 !important;
        color: #1e3a5f !important;
        border-radius: 6px !important;
    }

    /* ─── Table Core ─── */
    #productTable {
        font-family: 'Inter', sans-serif !important;
        font-size: 13px !important;
        width: 100% !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }

    #productTable thead th {
        background: #f8fafc !important;
        color: #64748b !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.55px !important;
        padding: 13px 14px !important;
        border-top: none !important;
        border-bottom: 2px solid #e2e8f0 !important;
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    #productTable tbody td {
        padding: 11px 14px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9 !important;
        color: #334155 !important;
        font-size: 13px !important;
        background: #ffffff !important;
    }

    #productTable tbody tr {
        transition: background 0.15s ease;
    }
    #productTable tbody tr:hover td {
        background: #f8faff !important;
    }
    #productTable tbody tr.secondary-row td {
        background: #fffbeb !important;
    }
    #productTable tbody tr.secondary-row:hover td {
        background: #fef9e7 !important;
    }
    #productTable tbody tr:last-child td {
        border-bottom: none !important;
    }

    /* ─── Product Image Cell ─── */
    .prod-img-thumb {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        border: 1.5px solid #e2e8f0;
    }
    .prod-no-img {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        background: #f1f5f9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #cbd5e1;
        font-size: 16px;
        border: 1.5px solid #e2e8f0;
    }

    /* ─── Item Code ─── */
    .item-code-pill {
        font-family: 'JetBrains Mono', 'Courier New', monospace;
        font-size: 11.5px;
        font-weight: 700;
        color: #1e3a5f;
        background: rgba(30,58,95,0.07);
        padding: 4px 10px;
        border-radius: 6px;
        letter-spacing: 0.4px;
        display: inline-block;
        white-space: nowrap;
    }

    /* ─── Badges ─── */
    .badge-branch {
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        background: rgba(30,58,95,0.08);
        color: #1e3a5f;
        border: 1px solid rgba(30,58,95,0.15);
        letter-spacing: 0.2px;
        display: inline-block;
        white-space: nowrap;
    }
    .badge-in-stock {
        font-family: 'Inter', sans-serif;
        font-size: 11px; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
        background: rgba(13,159,110,0.1);
        color: #0d9f6e;
        border: 1px solid rgba(13,159,110,0.2);
    }
    .badge-no-stock {
        font-family: 'Inter', sans-serif;
        font-size: 11px; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
        background: rgba(245,158,11,0.1);
        color: #b45309;
        border: 1px solid rgba(245,158,11,0.2);
    }
    .badge-primary-role {
        font-family: 'Inter', sans-serif;
        font-size: 11px; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
        background: rgba(13,159,110,0.1);
        color: #0d9f6e;
        border: 1px solid rgba(13,159,110,0.2);
    }
    .badge-secondary-role {
        font-family: 'Inter', sans-serif;
        font-size: 11px; font-weight: 700;
        padding: 4px 10px; border-radius: 20px;
        background: rgba(245,158,11,0.1);
        color: #b45309;
        border: 1px solid rgba(245,158,11,0.2);
    }
    .badge-qty {
        font-family: 'Inter', sans-serif;
        font-size: 11.5px; font-weight: 700;
        padding: 3px 9px; border-radius: 6px;
        background: rgba(30,58,95,0.08);
        color: #1e3a5f;
        border: 1px solid rgba(30,58,95,0.12);
        min-width: 32px;
        display: inline-block;
        text-align: center;
    }
    .badge-no-qty {
        font-family: 'Inter', sans-serif;
        font-size: 11px; font-weight: 700;
        padding: 3px 9px; border-radius: 6px;
        background: rgba(220,53,69,0.08);
        color: #dc3545;
        border: 1px solid rgba(220,53,69,0.15);
    }

    .stock-location-badge {
        cursor: pointer !important;
        transition: all 0.18s ease;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }
    .stock-location-badge:hover {
        background: #1e3a5f !important;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(30, 58, 95, 0.25);
    }
    .stock-location-badge:hover small {
        color: #cbd5e1 !important;
    }
    .slm-loc-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 9px 12px;
        margin-bottom: 7px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.15s ease;
    }
    .slm-loc-card:hover {
        border-color: #cbd5e1;
        background: #fdfefe;
    }
    .slm-loc-card:last-child {
        margin-bottom: 0;
    }
    .slm-loc-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }
    .slm-icon-shop {
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
    }
    .slm-icon-wh {
        background: rgba(217, 119, 6, 0.1);
        color: #d97706;
    }

    /* ─── Stock By Branch Column ─── */
    .branch-stock-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 5px;
        font-size: 12.5px;
    }
    .branch-stock-row:last-child { margin-bottom: 0; }
    .branch-stock-name {
        font-weight: 600;
        color: #475569;
        font-size: 12px;
        min-width: 80px;
    }

    /* ─── Category Cell ─── */
    .cat-main { font-weight: 600; color: #1e293b; font-size: 13px; }
    .cat-sub   { font-size: 11.5px; color: #94a3b8; margin-top: 2px; }

    /* ─── Item Name Cell ─── */
    .item-name-text {
        font-weight: 600;
        color: #1e293b;
        font-size: 13px;
        max-width: 200px;
    }

    /* ─── Price Cell ─── */
    .price-cell {
        font-weight: 700;
        color: #1e293b;
        font-size: 13px;
        white-space: nowrap;
    }
    .price-cell .currency-label {
        font-size: 10px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-right: 2px;
    }

    /* ─── Action Buttons ─── */
    .btn-view-product {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 7px;
        background: rgba(245,158,11,0.12);
        color: #92640a;
        border: 1px solid rgba(245,158,11,0.3);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .btn-view-product:hover {
        background: rgba(245,158,11,0.2);
        border-color: rgba(245,158,11,0.5);
        transform: translateY(-1px);
    }

    .btn-more-actions {
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 7px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .btn-more-actions:hover {
        background: #1e3a5f;
        color: #ffffff;
        border-color: #1e3a5f;
        transform: translateY(-1px);
    }

    /* ─── Dropdown Menu ─── */
    .custom-dropdown {
        border-radius: 10px;
        padding: 6px;
        min-width: 210px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.12), 0 4px 10px rgba(0,0,0,0.06);
    }
    .custom-dropdown .dropdown-item {
        border-radius: 6px;
        padding: 9px 14px;
        font-size: 13px;
        font-weight: 500;
        color: #334155;
        font-family: 'Inter', sans-serif;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.15s;
    }
    .custom-dropdown .dropdown-item:hover {
        background: #f1f5f9;
        color: #1e3a5f;
        padding-left: 18px;
    }
    .custom-dropdown .dropdown-divider {
        border-color: #f1f5f9;
        margin: 4px 0;
    }

    /* ─── PVM Compact Premium Modal Styling (Ameen & Sons Theme) ─── */
    #productViewModal .modal-dialog {
        max-width: 820px !important;
        margin: 1.75rem auto;
    }
    #productViewModal .modal-content {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.18);
    }
    #productViewModal .modal-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
        padding: 10px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .pvm-header-icon {
        width: 32px;
        height: 32px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: #c8973a;
        flex-shrink: 0;
    }
    .pvm-section-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 9px 12px;
        margin-bottom: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
    }
    .pvm-section-title {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #1e3a5f;
        margin-bottom: 7px;
        display: flex;
        align-items: center;
        gap: 5px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 4px;
    }
    .pvm-label {
        font-size: 9.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
        margin-bottom: 1px;
        font-family: 'Inter', sans-serif;
    }
    .pvm-value {
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        font-family: 'Inter', sans-serif;
        line-height: 1.2;
    }
    .pvm-img-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        margin-bottom: 0;
    }
    .pvm-stat-card {
        border-radius: 8px;
        padding: 7px 10px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        margin-bottom: 0;
    }
    #productViewModal .standard-field,
    #productViewModal .customize-field { display: none; }
    #productViewModal .standard-field.d-show,
    #productViewModal .customize-field.d-show { display: block; }
    .color-badge {
        display: inline-block;
        padding: 2px 8px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 10.5px;
        font-weight: 600;
        margin: 1px;
        color: #334155;
        font-family: 'Inter', sans-serif;
    }

    /* ─── Dropdown Appended (JS Clipping Fix) ─── */
    .dropdown-appended {
        display: none;
        position: absolute;
    }

    /* ─── Multi-Select Branch Filter Styling ─── */
    .select2-container--default .select2-selection--multiple {
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 6px !important;
        min-height: 34px !important;
        padding: 2px 5px !important;
        background-color: #ffffff !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%) !important;
        border: none !important;
        color: #ffffff !important;
        border-radius: 4px !important;
        padding: 2px 8px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        margin-top: 2px !important;
        margin-right: 4px !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #ffffff !important;
        margin-right: 5px !important;
        font-weight: bold !important;
        border: none !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #fca5a5 !important;
        background: transparent !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #1e3a5f !important;
        box-shadow: 0 0 0 2px rgba(30, 58, 95, 0.1) !important;
    }

    /* ─── Mobile Product Card Layout (No Horizontal Scroll) ─── */
    @media (max-width: 991px) {
        .product-card-header {
            flex-direction: column !important;
            align-items: flex-start !important;
            padding: 14px 16px !important;
            gap: 12px !important;
        }
        .product-card-header .d-flex {
            width: 100% !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 8px !important;
        }
        .btn-add-product {
            width: 100% !important;
            justify-content: center !important;
            padding: 11px 16px !important;
            font-size: 14px !important;
            border-radius: 10px !important;
        }
        .product-card .dataTables_wrapper {
            padding: 10px 8px !important;
            overflow-x: visible !important;
        }
        .table-responsive {
            overflow-x: visible !important;
            border: none !important;
        }
        div.dataTables_wrapper div.dataTables_filter {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            float: none !important;
            text-align: left !important;
            margin-bottom: 12px !important;
            gap: 8px !important;
        }
        .brand-filter-box {
            width: 100% !important;
            margin-right: 0 !important;
        }
        .brand-filter-box > div {
            width: 100% !important;
        }
        .brand-filter-box select {
            width: 100% !important;
            max-width: 100% !important;
            height: 42px !important;
            border-radius: 10px !important;
            font-size: 14px !important;
        }
        div.dataTables_wrapper div.dataTables_filter input {
            width: 100% !important;
            margin-left: 0 !important;
            height: 42px !important;
            border-radius: 10px !important;
            font-size: 14px !important;
        }
        div.dataTables_wrapper div.dataTables_length {
            margin-bottom: 10px !important;
        }

        /* Transform #productTable into Modern Mobile Cards */
        #productTable, 
        #productTable tbody {
            display: block !important;
            width: 100% !important;
        }

        #productTable thead {
            display: none !important;
        }

        #productTable tbody tr {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 14px !important;
            padding: 14px 16px !important;
            margin-bottom: 14px !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05) !important;
            position: relative !important;
            gap: 6px !important;
            transition: all 0.2s ease !important;
        }

        #productTable tbody tr:hover td {
            background: transparent !important;
        }

        #productTable tbody td {
            display: block !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
            text-align: left !important;
        }

        /* 1. Item Name - Full Width Top */
        #productTable tbody tr td:nth-child(8) {
            order: 1 !important;
            width: 100% !important;
            margin-bottom: 6px !important;
        }
        #productTable tbody tr td:nth-child(8) .item-name-text {
            font-size: 16px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            line-height: 1.3 !important;
            max-width: 100% !important;
        }

        /* 2. Image Thumbnail + Item Code in SAME LINE */
        #productTable tbody tr td:nth-child(6) {
            order: 2 !important;
            width: auto !important;
            margin-right: 10px !important;
            display: flex !important;
            align-items: center !important;
        }
        #productTable tbody tr td:nth-child(3) {
            order: 2 !important;
            width: auto !important;
            display: flex !important;
            align-items: center !important;
            align-self: center !important;
        }

        /* 3. Hide Category & Subcategory in Mobile View */
        #productTable tbody tr td:nth-child(7) {
            display: none !important;
        }

        /* 4. Stock & Price in SAME LINE */
        #productTable tbody tr td:nth-child(4) {
            order: 5 !important;
            flex: 1 1 48% !important;
            width: 48% !important;
            font-size: 13px !important;
            color: #334155 !important;
            display: flex !important;
            align-items: center !important;
            margin-top: 6px !important;
        }
        #productTable tbody tr td:nth-child(4)::before {
            content: "Stock: ";
            font-weight: 700;
            color: #1e293b;
            font-size: 12.5px;
            margin-right: 4px;
        }

        #productTable tbody tr td:nth-child(10) {
            order: 5 !important;
            flex: 1 1 48% !important;
            width: 48% !important;
            font-size: 13.5px !important;
            color: #1e293b !important;
            font-weight: 700 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            text-align: right !important;
            margin-top: 6px !important;
        }
        #productTable tbody tr td:nth-child(10)::before {
            content: "Price: ";
            font-weight: 700;
            color: #64748b;
            font-size: 12.5px;
            margin-right: 4px;
        }

        /* 5. Action Buttons Bar (VIEW & MORE at VERY BOTTOM of Mobile Card) */
        #productTable tbody tr td.action-cell,
        #productTable tbody tr td:last-child {
            order: 99 !important;
            margin-top: 10px !important;
            padding-top: 12px !important;
            border-top: 1px dashed #cbd5e1 !important;
            display: block !important;
            width: 100% !important;
        }

        #productTable tbody tr td.action-cell > div,
        #productTable tbody tr td:last-child > div {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            width: 100% !important;
        }

        #productTable tbody tr td.action-cell .btn-view-product,
        #productTable tbody tr td:last-child .btn-view-product {
            flex: 1 1 50% !important;
            justify-content: center !important;
            padding: 10px 14px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            border-radius: 9px !important;
            background: rgba(245,158,11,0.15) !important;
            color: #92640a !important;
            border: 1px solid rgba(245,158,11,0.35) !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03) !important;
        }

        #productTable tbody tr td.action-cell .btn-group,
        #productTable tbody tr td:last-child .btn-group {
            flex: 1 1 50% !important;
            display: flex !important;
            width: 100% !important;
        }

        #productTable tbody tr td.action-cell .btn-more-actions,
        #productTable tbody tr td:last-child .btn-more-actions {
            width: 100% !important;
            justify-content: center !important;
            padding: 10px 14px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            border-radius: 9px !important;
            background: #f1f5f9 !important;
            color: #1e293b !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03) !important;
        }

        #productTable tbody tr td.action-cell .dropdown-menu,
        #productTable tbody tr td:last-child .dropdown-menu {
            width: 100% !important;
            min-width: 240px !important;
            z-index: 10000 !important;
            margin-top: 6px !important;
        }

        /* Hide unnecessary index, checkbox, model, alert qty, brand columns on mobile */
        #productTable tbody tr td:nth-child(1),
        #productTable tbody tr td:nth-child(2),
        #productTable tbody tr td:nth-child(5),
        #productTable tbody tr td:nth-child(9),
        #productTable tbody tr td:nth-child(11),
        #productTable tbody tr td:nth-child(12) {
            display: none !important;
        }

        /* Modal Mobile Improvements */
        #productViewModal .modal-dialog {
            margin: 0.5rem !important;
        }
        #productViewModal .modal-content {
            border-radius: 14px !important;
        }
        #productViewModal .pvm-section-box {
            padding: 12px 14px !important;
            border-radius: 10px !important;
            margin-bottom: 10px !important;
        }
        #productViewModal .pvm-stat-card {
            padding: 12px 14px !important;
            border-radius: 10px !important;
        }
    }
</style>

@php 
    $isSuperAdmin = isset($isSuperAdmin) ? $isSuperAdmin : false;
    $selectedBranchIds = isset($selectedBranchIds) ? $selectedBranchIds : [];
@endphp

{{-- ==================== PRODUCT TABLE ==================== --}}
<div class="product-page-wrap">
<div class="product-card">
    <div class="product-card-header">
        <div class="header-left">
            <h5>
                <span class="icon-box"><i class="fas fa-box"></i></span>
                Product List
            </h5>
            <small>Manage all products &amp; inventory</small>
        </div>
        <div class="d-flex align-items-center" style="gap: 10px; flex-wrap: wrap;">
            @if($isSuperAdmin)
            <div class="d-flex align-items-center" style="gap: 8px; background: #f8fafc; padding: 4px 10px; border-radius: 8px; border: 1.5px solid #e2e8f0;">
                <label for="branchFilter" style="margin: 0; font-size: 11.5px; font-weight: 700; color: #475569; white-space: nowrap; text-transform: uppercase; letter-spacing: 0.4px;">
                    <i class="fas fa-code-branch text-primary mr-1"></i> Branches:
                </label>
                <div style="min-width: 240px; max-width: 380px;">
                    <select id="branchFilter" class="form-control" multiple="multiple" style="width: 100%;">
                        @foreach($branchesList as $b)
                            <option value="{{ $b->id }}" {{ (!empty($selectedBranchIds) && in_array($b->id, $selectedBranchIds)) ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if(!empty($selectedBranchIds))
                    <button type="button" id="clearBranchFilter" class="btn btn-sm btn-outline-danger" title="Show All Branches" style="padding: 3px 8px; font-size: 11px; font-weight: 700; border-radius: 6px; white-space: nowrap;">
                        <i class="fas fa-undo mr-1"></i> All
                    </button>
                @endif
            </div>
            @endif

            <button type="button" onclick="openProductPreview()" class="btn-preview-product" title="Open Clean Product Preview & Export">
                <i class="fas fa-eye text-primary"></i> Preview
            </button>

            <a href="{{ url('create_prodcut') }}" class="btn-add-product">
                <i class="fas fa-plus"></i> Add Product
            </a>
        </div>
    </div>

    {{-- Success Alert --}}
    @if(session()->has('success'))
    <div style="padding: 0 24px; margin-top:16px;">
        <div class="alert alert-success alert-dismissible fade show" style="border:none; border-radius:10px; background:rgba(13,159,110,0.08); color:#0d9f6e; border-left:4px solid #0d9f6e; font-size:13px; font-family:'Inter',sans-serif;">
            <i class="fas fa-check-circle" style="margin-right:6px;"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color:#0d9f6e;">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </div>
    @endif

    @php
        $brands = isset($brands) ? $brands : \App\Models\Brand::orderBy('name')->get();
    @endphp

    {{-- Brand Filter Component (injected dynamically next to DataTables search bar) --}}
    <div id="brandFilterContainer" style="display:none;" class="brand-filter-box">
        <div style="position: relative; display: inline-flex; align-items: center;">
            <i class="fas fa-tag" style="position: absolute; left: 11px; font-size: 11px; pointer-events: none; color: #64748b; z-index: 2;"></i>
            <select id="brandFilterSelect" class="form-control" style="height: 38px; min-width: 175px; max-width: 240px; border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 4px 26px 4px 28px; font-size: 13px; font-weight: 500; font-family: 'Inter', sans-serif; color: #1e293b; background-color: #ffffff; cursor: pointer; outline: none; box-shadow: 0 1px 2px rgba(0,0,0,0.04);">
                <option value="">🏷️ All Brands</option>
                <option value="__NO_BRAND__">-- Unbranded / None --</option>
                @foreach($brands as $b)
                    @if(!empty($b->name))
                        <option value="{{ $b->name }}" data-brand-id="{{ $b->id }}">{{ $b->name }}</option>
                    @endif
                @endforeach
            </select>
            <button type="button" id="clearBrandFilterBtn" title="Clear Brand Filter" style="display: none; position: absolute; right: 8px; background: none; border: none; padding: 0; color: #94a3b8; cursor: pointer; font-size: 12px; z-index: 2;">
                <i class="fas fa-times-circle"></i>
            </button>
        </div>
    </div>

    <div class="table-responsive" style="overflow-x: auto;">
        <table id="productTable" class="table" style="width:100%">
            <thead>
                <tr>
                    <th style="width:28px; text-align:center; padding: 13px 6px;"><input type="checkbox" id="selectAll" style="cursor:pointer;"></th>
                    <th style="width:30px; text-align:center; padding: 13px 6px;">#</th>
                    <th style="white-space: nowrap; min-width: 105px;">Item Code</th>
                    @if($isSuperAdmin)
                        <th style="white-space: nowrap; min-width: 150px;">In-Stock Branches</th>
                        <th style="white-space: nowrap; min-width: 105px;">Stock Status</th>
                    @else
                        <th style="white-space: nowrap;">Stock</th>
                        <th style="white-space: nowrap; min-width: 95px;">Status</th>
                    @endif
                    <th style="width:64px; text-align:center;">Image</th>
                    <th style="white-space: nowrap;">Category / Sub</th>
                    <th style="min-width: 170px;">Item Name</th>
                    <th>Model</th>
                    <th style="white-space: nowrap;">Price</th>
                    <th style="width:80px; text-align:center;">Alert Qty</th>
                    <th>Brand</th>
                    <th style="width:130px; text-align:center;">Action</th>
                </tr>
            </thead>
                <tbody>
                    @foreach($products as $key => $product)
                    <tr class="{{ (!$isSuperAdmin && $product->is_secondary) ? 'secondary-row' : '' }}">
                        <td style="text-align:center; padding: 10px 6px;"><input type="checkbox" class="selectProduct" value="{{ $product->id }}" style="cursor:pointer;"></td>
                        <td style="text-align:center; padding: 10px 6px; color:#94a3b8; font-weight:700; font-size:12px;">{{ $key + 1 }}</td>
                        <td data-search="{{ $isSuperAdmin ? $product->item_code : ($product->branch_item_code ?? $product->item_code) }}" style="white-space: nowrap;">
                            <span class="item-code-pill">
                                @if($isSuperAdmin)
                                    {{ $product->item_code }}
                                @else
                                    {{ $product->branch_item_code ?? $product->item_code }}
                                @endif
                            </span>
                        </td>

                        {{-- 1. In-Stock Branches (Placed BEFORE Stock Status) --}}
                        @if($isSuperAdmin)
                            <td>
                                @if($product->all_warehouse_stocks && count($product->all_warehouse_stocks) > 0)
                                    @foreach($product->all_warehouse_stocks as $stock)
                                        <div class="branch-stock-row">
                                            <span class="branch-stock-name">{{ $stock['branch_name'] }}:</span>
                                            <span class="badge-qty stock-location-badge" data-product-id="{{ $product->id }}" title="Click to view shop &amp; warehouse stock">
                                                @if(($product->piece_per_pack ?? 1) > 1)
                                                    {{ \App\Models\Product::formatCartonPieces((float)$stock['quantity'], (float)$product->piece_per_pack, $product->unit?->name) }}
                                                    <small style="color:#64748b; font-size:10px;">({{ number_format($stock['quantity'], 0) }} Pcs)</small>
                                                @else
                                                    {{ $stock['quantity'] }}
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach
                                @else
                                    <span class="badge-no-qty stock-location-badge" data-product-id="{{ $product->id }}" title="Click to view shop &amp; warehouse stock">No Stock</span>
                                @endif
                            </td>
                        @else
                            <td>
                                @if($product->branch_stock_qty > 0)
                                    <span class="badge-qty stock-location-badge" data-product-id="{{ $product->id }}" title="Click to view shop &amp; warehouse stock">
                                        @if(($product->piece_per_pack ?? 1) > 1)
                                            {{ \App\Models\Product::formatCartonPieces((float)$product->branch_stock_qty, (float)$product->piece_per_pack, $product->unit?->name) }}
                                            <small style="color:#64748b; font-size:10px;">({{ number_format($product->branch_stock_qty, 0) }} Pcs)</small>
                                        @else
                                            {{ $product->branch_stock_qty }}
                                        @endif
                                    </span>
                                @else
                                    <span class="badge-no-qty stock-location-badge" data-product-id="{{ $product->id }}" title="Click to view shop &amp; warehouse stock">Out</span>
                                @endif
                            </td>
                        @endif

                        {{-- 2. Stock Status --}}
                        @if($isSuperAdmin)
                            <td style="white-space: nowrap;">
                                @if($product->all_warehouse_stocks && count($product->all_warehouse_stocks) > 0)
                                    <span class="badge-in-stock"><i class="fas fa-check-circle" style="font-size:10px; margin-right:3px;"></i>In Stock</span>
                                @else
                                    <span class="badge-no-stock"><i class="fas fa-circle" style="font-size:8px; margin-right:3px;"></i>No Stock</span>
                                @endif
                            </td>
                        @else
                            <td>
                                @if($product->is_primary)
                                    <span class="badge-primary-role"><i class="fas fa-check-circle" style="font-size:10px; margin-right:3px;"></i>Primary</span>
                                @else
                                    <span class="badge-secondary-role"><i class="fas fa-circle" style="font-size:8px; margin-right:3px;"></i>Secondary</span>
                                @endif
                            </td>
                        @endif

                        <td>
                            @if($product->image)
                                <img src="{{ asset('uploads/products/' . $product->image) }}" class="prod-img-thumb">
                            @else
                                <span class="prod-no-img"><i class="fas fa-image"></i></span>
                            @endif
                        </td>
                        <td data-search="{{ ($product->category_relation->name ?? '') . ' ' . ($product->sub_category_relation->name ?? '') }}">
                            <div class="cat-main">{{ $product->category_relation->name ?? '-' }}</div>
                            <div class="cat-sub">{{ $product->sub_category_relation->name ?? '-' }}</div>
                        </td>
                        <td data-search="{{ $product->item_name }}">
                            <div class="item-name-text">
                                {{ $product->item_name }}
                                @if($product->has_variants)
                                    <span class="badge ml-1" style="font-size: 9.5px; font-weight: 700; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; border-radius: 4px; padding: 2px 6px;">
                                        <i class="fas fa-palette mr-0.5"></i> Variants
                                    </span>
                                @endif
                                @if(isset($product->tracking_type) && strtolower($product->tracking_type) === 'serial')
                                    <span class="badge ml-1" style="font-size: 9.5px; font-weight: 700; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; border-radius: 4px; padding: 2px 6px;" title="Serial / IMEI Tracked">
                                        <i class="fas fa-barcode mr-0.5"></i> Serial
                                    </span>
                                @endif
                            </div>
                            @if($product->branch)
                                <div style="font-size: 11px; color: #64748b; opacity: 0.68; margin-top: 3px; font-weight: 500;">
                                    <i class="fas fa-store-alt mr-1" style="font-size: 9px;"></i>Origin: {{ $product->branch->name }}
                                </div>
                            @endif
                        </td>
                        <td data-search="{{ $product->model ?? '' }}" style="color:#64748b; font-size:12.5px;">{{ $product->model ?? '-' }}</td>
                        <td class="price-cell"><span class="currency-label">PKR</span>{{ number_format($product->price) }}</td>
                        <td style="color:#64748b; font-weight:600; font-size:13px; text-align:center;">{{ $product->alert_quantity }}</td>
                        <td data-search="{{ $product->brand->name ?? '' }}" data-brand="{{ strtolower($product->brand->name ?? '') }}" data-brand-id="{{ $product->brand_id ?? '' }}" style="font-size:12.5px; font-weight:500; color:#475569;">{{ $product->brand->name ?? '-' }}</td>
                        <td class="action-cell" style="text-align:center; white-space:nowrap;">
                            <div style="display:inline-flex; align-items:center; gap:6px;">
                                <button type="button" class="btn-view-product viewProductBtn" data-id="{{ $product->id }}">
                                    <i class="fas fa-eye" style="font-size:11px;"></i> View
                                </button>
                                <div class="btn-group">
                                    <button type="button" class="btn-more-actions dropdown-toggle" data-toggle="dropdown" data-boundary="window" aria-expanded="false">
                                        More <i class="fas fa-chevron-down" style="font-size:9px;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                                        @if(auth()->user()->can('product.edit') || auth()->user()->can('edit product') || auth()->user()->hasAnyRole(['super admin', 'admin']))
                                            <li><a class="dropdown-item" href="{{ route('products.edit', $product->id) }}"><i class="fas fa-edit" style="color:#1e3a5f; width:16px;"></i> Edit Profile</a></li>
                                            <li><a class="dropdown-item" href="{{ route('opening.stocks.edit', $product->id) }}"><i class="fas fa-dollar-sign" style="color:#0d9f6e; width:16px;"></i> Edit Stock &amp; Pricing</a></li>
                                        @endif
                                        <li><a class="dropdown-item" href="{{ route('generate-barcode-image', $product->id) }}"><i class="fas fa-barcode" style="color:#64748b; width:16px;"></i> Generate Barcode</a></li>
                                        @if(auth()->user()->can('product.edit') || auth()->user()->can('edit product') || auth()->user()->hasAnyRole(['super admin', 'admin']))
                                            <li><div class="dropdown-divider"></div></li>
                                            <li>
                                                <a class="dropdown-item btn-delete-product" href="javascript:void(0)"
                                                   data-id="{{ $product->id }}"
                                                   data-name="{{ $product->item_name }}"
                                                   style="color:#dc2626 !important;">
                                                    <i class="fas fa-trash-alt" style="color:#dc2626; width:16px;"></i> Delete Product
                                                </a>
                                            </li>
                                        @endif
                                        @if($product->is_assembled)
                                            <li><div class="dropdown-divider"></div></li>
                                            <li><a class="dropdown-item" href="{{ route('assembly.report.show', $product->id) }}"><i class="fas fa-cogs" style="color:#7c3aed; width:16px;"></i> Assembly Report</a></li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
</div>
</div>

{{-- ==================== STOCK LOCATION BREAKDOWN MODAL (Compact & Clean) ==================== --}}
<div class="modal fade" id="stockLocationModal" tabindex="-1" role="dialog" aria-labelledby="slmLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden; background: #ffffff;">

            {{-- HEADER --}}
            <div class="modal-header text-white border-0 px-3 py-2.5" style="background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);">
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <div style="width: 28px; height: 28px; border-radius: 6px; background: rgba(200,151,58,0.2); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-boxes-stacked" style="color: #c8973a; font-size: 13px;"></i>
                    </div>
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0 text-white" id="slmLabel" style="font-size: 13.5px; line-height: 1.2;">Stock by Location</h6>
                        <small style="color: #cbd5e1; font-size: 10.5px;">Live shop &amp; warehouse breakdown</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.9; outline: none;">
                    <span aria-hidden="true" style="font-size: 22px;">&times;</span>
                </button>
            </div>

            {{-- BODY --}}
            <div class="modal-body p-3" style="background: #f8fafc;">
                {{-- Product Title Card --}}
                <div class="p-2.5 rounded-lg mb-2.5 bg-white border" style="border-color: #e2e8f0 !important; border-radius: 9px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                    <div class="d-flex justify-content-between align-items-center" style="gap: 12px;">
                        <div style="min-width: 0; flex: 1;">
                            <div class="font-weight-bold text-dark text-truncate mb-1" id="slm_product_name" style="font-size: 13.5px; line-height: 1.3;" title="">Loading...</div>
                            <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                <span class="badge" id="slm_item_code" style="background: #1e3a5f; color: #ffffff; font-size: 10px; font-weight: 700; padding: 2.5px 7px; border-radius: 4px; letter-spacing: 0.3px;">-</span>
                                <span class="badge" id="slm_brand_cat" style="background: #f1f5f9; color: #475569; font-size: 10.5px; font-weight: 600; padding: 2.5px 7px; border-radius: 4px; border: 1px solid #e2e8f0;">-</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 text-right px-2.5 py-1.5 rounded" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 8px; min-width: 95px;">
                            <div style="font-size: 8.5px; text-transform: uppercase; font-weight: 700; color: #15803d; letter-spacing: 0.5px; line-height: 1;">
                                <i class="fas fa-cubes mr-0.5"></i> TOTAL STOCK
                            </div>
                            <div class="font-weight-bolder text-success mt-1" id="slm_total_stock" style="font-size: 15.5px; line-height: 1.1; font-family: 'Inter', sans-serif;">0</div>
                        </div>
                    </div>
                </div>

                {{-- Loading Spinner --}}
                <div id="slm_loading" class="text-center py-4">
                    <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                    <div class="text-muted mt-2" style="font-size: 11.5px;">Fetching live stock locations...</div>
                </div>

                {{-- Locations Container --}}
                <div id="slm_locations_list" style="display: none; max-height: 290px; overflow-y: auto;">
                    {{-- Dynamically injected location cards --}}
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="modal-footer bg-white py-1.5 px-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted" style="font-size: 10.5px;"><i class="fas fa-check-circle mr-1 text-success"></i>100% live inventory parity</small>
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal" data-bs-dismiss="modal" style="font-size: 11.5px; padding: 3px 12px; border-radius: 6px;">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- ==================== PRODUCT VIEW MODAL (Compact Ameen & Sons Premium Theme) ==================== --}}
<div class="modal fade" id="productViewModal" tabindex="-1" role="dialog" aria-labelledby="pvmLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden; background: #ffffff;">

            {{-- HEADER --}}
            <div class="modal-header text-white border-0 px-3 py-2" style="background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);">
                <div class="d-flex align-items-center" style="gap: 10px;">
                    <div class="pvm-header-icon">
                        <i class="fas fa-boxes-packing" style="color: #c8973a; font-size: 14px;"></i>
                    </div>
                    <div>
                        <h6 class="modal-title font-weight-bold mb-0 text-white" id="pvmLabel" style="font-size: 14px; letter-spacing: -0.2px;">Product Specifications</h6>
                        <div class="d-flex align-items-center" style="margin-top: 1px;">
                            <span class="badge" style="background: rgba(255,255,255,0.18); color: #ffffff; font-weight: 600; font-size: 10.5px; border-radius: 4px; padding: 2px 8px;" id="pvm_header_sub">Loading...</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.85; text-shadow: none; font-size: 20px; padding: 0.6rem 1rem;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            {{-- BODY --}}
            <div class="modal-body p-3" style="background: #f8fafc;">

                {{-- 1. TOP HERO CARD: Image + Item Code + Item Name + Live Stock Summary --}}
                <div class="card border-0 shadow-sm mb-2.5" style="border-radius: 10px; background: #ffffff; border: 1.5px solid #e2e8f0 !important;">
                    <div class="card-body p-2.5 d-flex align-items-center justify-content-between flex-wrap" style="gap: 12px;">
                        
                        {{-- Left: Image + Code + Title + Category --}}
                        <div class="d-flex align-items-center" style="gap: 12px; flex: 1; min-width: 240px;">
                            {{-- Image Thumb --}}
                            <div class="pvm-img-card m-0 flex-shrink-0" style="width: 72px; height: 72px; border-radius: 8px; border: 1.5px solid #e2e8f0; background: #f8fafc; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                <img id="pvm_image" src="" alt="Product" class="img-fluid" style="max-height: 100%; object-fit: contain; display: none;">
                                <div id="pvm_no_image" class="text-center text-muted p-1">
                                    <i class="fas fa-image" style="font-size: 22px; color: #cbd5e1;"></i>
                                    <div style="font-size: 9px; font-weight: 600; color: #94a3b8; margin-top: 1px;">No Image</div>
                                </div>
                            </div>

                            {{-- Code & Name --}}
                            <div style="min-width: 0;">
                                <div class="d-flex align-items-center flex-wrap" style="gap: 6px; margin-bottom: 3px;">
                                    <span class="item-code-pill" id="pvm_item_code" style="font-size: 11px; padding: 2px 8px; background: #1e3a5f; color: #ffffff; font-weight: 700; border-radius: 4px;">-</span>
                                    <span class="badge" style="background: #e2e8f0; color: #475569; font-weight: 700; font-size: 10.5px; border-radius: 4px; padding: 2px 7px;" id="pvm_brand_badge">-</span>
                                </div>
                                <h5 class="font-weight-bold text-dark mb-0.5 text-truncate" id="pvm_item_name" style="font-size: 15px; letter-spacing: -0.2px;">-</h5>
                                <div class="text-muted" style="font-size: 11.5px;">
                                    <i class="fas fa-sitemap mr-1" style="font-size: 10px; color: #64748b;"></i>
                                    <span id="pvm_hero_cat_sub" class="font-weight-600 text-secondary">-</span>
                                </div>
                            </div>
                        </div>

                        {{-- Right: Pricing Card & Live Stock Counter --}}
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <div class="p-2 px-3 rounded-lg text-right" style="background: #f8fafc; border: 1.5px solid #cbd5e1; min-width: 140px; border-radius: 8px;">
                                <div class="text-secondary font-weight-700" style="font-size: 9px; letter-spacing: 0.5px; text-transform: uppercase;">
                                    <i class="fas fa-tag text-primary mr-1"></i> RATES / PRICING
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-0.5" style="font-size: 11px;">
                                    <span class="text-muted font-weight-600">Retail:</span>
                                    <span class="font-weight-bold text-success ml-2" id="pvm_retail">PKR 0</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" style="font-size: 10.5px;">
                                    <span class="text-muted font-weight-600">Wholesale:</span>
                                    <span class="font-weight-bold text-dark ml-2" id="pvm_wholesale">PKR 0</span>
                                </div>
                            </div>

                            <div class="p-2 px-3 rounded-lg text-right" style="background: #f0fdf4; border: 1.5px solid #86efac; min-width: 130px; border-radius: 8px;">
                                <div class="text-success font-weight-700" style="font-size: 9.5px; letter-spacing: 0.5px; text-transform: uppercase;">
                                    <i class="fas fa-cubes mr-1"></i> CURRENT STOCK
                                </div>
                                <div class="d-flex align-items-baseline justify-content-end" style="gap: 4px; margin-top: 1px;">
                                    <span class="font-weight-bolder text-success" style="font-size: 20px; line-height: 1;" id="pvm_stock">0</span>
                                    <span class="text-muted font-weight-bold" style="font-size: 11px;" id="pvm_unit_label">pcs</span>
                                </div>
                            </div>
                            <div id="pvm_low_stock_alert" class="p-2 px-2.5 rounded font-weight-bold text-danger text-center" style="background: rgba(239,68,68,0.12); border: 1.5px solid rgba(239,68,68,0.25); display: none; font-size: 9.5px; border-radius: 8px; line-height: 1.2;">
                                <i class="fas fa-exclamation-triangle d-block mb-0.5" style="font-size: 13px;"></i> Low Stock!<br>Min: <span id="pvm_alert_qty">0</span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- 3. SPECIFICATIONS GRID ROW (Classification, Identification, Packaging) --}}
                <div class="row no-gutters" style="margin-left: -4px; margin-right: -4px;">
                    {{-- 1. Classification & Hierarchy --}}
                    <div class="col-md-4 px-1 mb-2 mb-md-0">
                        <div class="pvm-section-box h-100 mb-0">
                            <div class="pvm-section-title">
                                <i class="fas fa-sitemap text-primary"></i> Classification
                            </div>
                            <div class="d-flex flex-column" style="gap: 6px;">
                                @if(auth()->user() && auth()->user()->hasRole('super admin'))
                                <div>
                                    <div class="pvm-label">Origin Branch</div>
                                    <div class="pvm-value"><span class="badge-branch" id="pvm_branch" style="font-size: 10px; padding: 1px 7px;">-</span></div>
                                </div>
                                @endif
                                <div>
                                    <div class="pvm-label">Category</div>
                                    <div class="pvm-value font-weight-bold text-dark" id="pvm_category">-</div>
                                </div>
                                <div>
                                    <div class="pvm-label">Sub Category</div>
                                    <div class="pvm-value text-secondary" id="pvm_subcategory">-</div>
                                </div>
                                <div>
                                    <div class="pvm-label">Brand</div>
                                    <div class="pvm-value font-weight-bold text-primary" id="pvm_brand">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Identification & Specs --}}
                    <div class="col-md-4 px-1 mb-2 mb-md-0">
                        <div class="pvm-section-box h-100 mb-0">
                            <div class="pvm-section-title">
                                <i class="fas fa-barcode text-info"></i> Identification &amp; Specs
                            </div>
                            <div class="d-flex flex-column" style="gap: 6px;">
                                <div>
                                    <div class="pvm-label">Barcode / SKU</div>
                                    <div class="pvm-value font-monospace" style="font-family: monospace; font-size: 11px; font-weight: 700; color: #1e3a5f;" id="pvm_barcode">-</div>
                                </div>
                                <div>
                                    <div class="pvm-label">Model / Series</div>
                                    <div class="pvm-value text-dark font-weight-600" id="pvm_model">-</div>
                                </div>
                                <div>
                                    <div class="pvm-label">HS Code</div>
                                    <div class="pvm-value text-secondary" id="pvm_hs_code">-</div>
                                </div>
                                <div>
                                    <div class="pvm-label mb-0.5">Colors</div>
                                    <div id="pvm_color">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Packaging Details --}}
                    <div class="col-md-4 px-1">
                        <div class="pvm-section-box h-100 mb-0">
                            <div class="pvm-section-title">
                                <i class="fas fa-box-open text-warning"></i> Packaging Details
                            </div>
                            <div class="d-flex flex-column" style="gap: 6px;">
                                <div>
                                    <div class="pvm-label">Pack Type</div>
                                    <div class="pvm-value"><span class="badge badge-info px-2 py-0.5" style="font-size: 9.5px; font-weight: 700;" id="pvm_pack_type">-</span></div>
                                </div>
                                <div>
                                    <div class="pvm-label">Base Unit</div>
                                    <div class="pvm-value font-weight-bold text-dark" id="pvm_unit">-</div>
                                </div>
                                <div class="customize-field">
                                    <div class="pvm-label">Pack Qty</div>
                                    <div class="pvm-value font-weight-bold text-primary" id="pvm_pack_qty">-</div>
                                </div>
                                <div class="customize-field">
                                    <div class="pvm-label">Unit/Pack</div>
                                    <div class="pvm-value font-weight-bold text-success" id="pvm_piece_per_pack">-</div>
                                </div>
                                <div class="customize-field">
                                    <div class="pvm-label">Loose Pcs</div>
                                    <div class="pvm-value font-weight-bold text-dark" id="pvm_loose_piece">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. PRODUCT VARIANTS & COLOR-WISE STOCK BREAKDOWN (Shown if product has variants) --}}
                <div class="mt-2.5" id="pvm_variants_container" style="display: none;">
                    <div class="pvm-section-box mb-0 p-2.5" style="border: 1px solid #bae6fd; background: #f0f9ff; border-radius: 8px;">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom border-info">
                            <span class="font-weight-bold text-dark" style="font-size: 12px;">
                                <i class="fas fa-palette text-primary mr-1"></i> Color Variants &amp; Live Stock Breakdown
                            </span>
                            <span class="badge" id="pvm_variants_count" style="background: #0284c7; color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px;">
                                0 Variants
                            </span>
                        </div>
                        <div class="table-responsive bg-white rounded border">
                            <table class="table table-bordered table-sm mb-0 text-center" style="font-size: 11.5px;">
                                <thead class="bg-light text-secondary">
                                    <tr>
                                        <th style="width: 30px;">#</th>
                                        <th class="text-left">Variant Name</th>
                                        <th class="text-left">Color</th>
                                        <th>Barcode</th>
                                        <th>Wholesale</th>
                                        <th>Retail Price</th>
                                        <th>Live Stock Status</th>
                                    </tr>
                                </thead>
                                <tbody id="pvm_variants_tbody">
                                    <!-- Populated via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>{{-- end modal-body --}}

            {{-- FOOTER --}}
            <div class="modal-footer bg-white py-1.5 px-3 border-top d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-dismiss="modal" style="font-size: 11.5px; font-weight: 600; border-radius: 6px;">
                    <i class="fas fa-times mr-1"></i> Close
                </button>
                @if(auth()->user()->can('product.edit') || auth()->user()->can('edit product') || auth()->user()->hasAnyRole(['super admin', 'admin']))
                    <a href="#" id="pvm_edit_btn" class="btn btn-sm px-3" style="background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%); color: #ffffff; font-size: 11.5px; font-weight: 700; border-radius: 6px; box-shadow: 0 2px 6px rgba(30,58,95,0.2);">
                        <i class="fas fa-edit mr-1"></i> Edit Stock &amp; Pricing
                    </a>
                @endif
            </div>

        </div>{{-- end modal-content --}}
    </div>{{-- end modal-dialog --}}
</div>{{-- end modal --}}

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

@else
    <div class="container py-4">
        <div class="alert alert-danger">You do not have permission to view Products.</div>
    </div>
@endcan
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {

    // ===== DataTable =====
    if ($.fn.DataTable) {
        var productSearchTerm = '';
        var selectedBrand = '';

        function escapeRegex(str) {
            return (str + '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        // Read clean search fields for a row (from DOM data-search or internal array)
        function getRowSearchFields(row) {
            if (row._cleanSearchFields) {
                return row._cleanSearchFields;
            }
            var tr = row.nTr;
            var cells = row.anCells;
            if (cells && cells.length > 11) {
                var getVal = function(idx) {
                    var el = cells[idx];
                    return el ? ((el.getAttribute('data-search') || el.textContent || '') + '').toLowerCase().trim() : '';
                };
                var bEl = cells[11];
                var bVal = bEl ? ((bEl.getAttribute('data-brand') !== null ? bEl.getAttribute('data-brand') : (bEl.getAttribute('data-search') || bEl.textContent || '')) + '').toLowerCase().trim() : '';
                if (bVal === '-') bVal = '';
                row._cleanSearchFields = {
                    itemName: getVal(7),
                    itemCode: getVal(2),
                    category: getVal(6),
                    model:    getVal(8),
                    brand:    bVal
                };
                return row._cleanSearchFields;
            }
            if (tr) {
                var $tds = $(tr).children('td');
                var bVal = ($tds.eq(11).attr('data-brand') !== undefined ? $tds.eq(11).attr('data-brand') : ($tds.eq(11).attr('data-search') || $tds.eq(11).text())).toLowerCase().trim();
                if (bVal === '-') bVal = '';
                row._cleanSearchFields = {
                    itemName: ($tds.eq(7).attr('data-search') || $tds.eq(7).text()).toLowerCase().trim(),
                    itemCode: ($tds.eq(2).attr('data-search') || $tds.eq(2).text()).toLowerCase().trim(),
                    category: ($tds.eq(6).attr('data-search') || $tds.eq(6).text()).toLowerCase().trim(),
                    model:    ($tds.eq(8).attr('data-search') || $tds.eq(8).text()).toLowerCase().trim(),
                    brand:    bVal
                };
                return row._cleanSearchFields;
            }
            var d = row._aData || [];
            var strip = function (val) {
                return ((val || '') + '').replace(/<[^>]+>/g, '').toLowerCase().trim();
            };
            var bVal = strip(d[11]);
            if (bVal === '-') bVal = '';
            row._cleanSearchFields = {
                itemName: strip(d[7]),
                itemCode: strip(d[2]),
                category: strip(d[6]),
                model:    strip(d[8]),
                brand:    bVal
            };
            return row._cleanSearchFields;
        }

        // Register custom sorting extension in DataTables for priority sorting across all pages
        $.fn.dataTable.ext.order['priority-product-search'] = function (settings, colIdx) {
            var term = (productSearchTerm || '').trim().toLowerCase();
            var terms = term.split(/\s+/).filter(Boolean);
            var firstTerm = terms[0] || '';
            var wordStartReg = firstTerm ? new RegExp('(?:^|[\\s\\-/])' + escapeRegex(firstTerm)) : null;

            var orderData = [];
            var totalRows = settings.aoData.length;

            for (var i = 0; i < totalRows; i++) {
                var rowObj = settings.aoData[i];
                var fields = getRowSearchFields(rowObj);

                if (!firstTerm) {
                    orderData.push(fields ? fields.itemName : String(i).padStart(6, '0'));
                    continue;
                }

                if (!fields) {
                    orderData.push('9_' + String(i).padStart(6, '0'));
                    continue;
                }

                var prio = 9;
                if (fields.itemName.startsWith(firstTerm)) {
                    prio = 0; // 0: Item Name STARTS with search term (e.g. "i" => "Intact...", "I.B.S...")
                } else if (wordStartReg && wordStartReg.test(fields.itemName)) {
                    prio = 1; // 1: Word in Item Name starts with search term (e.g. "inverter")
                } else if (fields.itemName.indexOf(firstTerm) !== -1) {
                    prio = 2; // 2: Item Name contains search term
                } else if (fields.brand.startsWith(firstTerm) || fields.model.startsWith(firstTerm) || fields.category.startsWith(firstTerm)) {
                    prio = 3; // 3: Brand/model/category starts with search term
                } else {
                    prio = 4; // 4: Other matches
                }

                orderData.push(prio + '_' + fields.itemName);
            }

            return orderData;
        };

        // Custom search extension for #productTable
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            if (settings.nTable.id !== 'productTable') return true;

            // 1. Brand filter
            if (selectedBrand) {
                var rowObj = settings.aoData[dataIndex];
                var fields = getRowSearchFields(rowObj);
                var rowBrand = fields ? (fields.brand || '') : ((data[11] || '').toLowerCase().trim());
                if (rowBrand === '-') rowBrand = '';

                if (selectedBrand === '__NO_BRAND__') {
                    if (rowBrand !== '') return false;
                } else {
                    if (rowBrand.toLowerCase() !== selectedBrand.toLowerCase()) {
                        return false;
                    }
                }
            }

            // 2. Keyword search
            if (!productSearchTerm) return true;

            var rawCode = (data[2] || '').toLowerCase();
            var cleanCode = rawCode.replace(/^(item-?|prod-?)/, '');
            var otherText = ((data[6] || '') + ' ' +
                            (data[7] || '') + ' ' +
                            (data[8] || '') + ' ' +
                            (data[11] || '')).toLowerCase();

            var fullText = otherText + ' ' + cleanCode;
            var fullTextWithRawCode = otherText + ' ' + rawCode;

            var terms = productSearchTerm.split(/\s+/).filter(Boolean);
            if (!terms.length) return true;

            for (var i = 0; i < terms.length; i++) {
                var term = terms[i];
                if (term.length === 1) {
                    var reg = new RegExp('(?:^|[^a-z0-9])' + escapeRegex(term));
                    if (!reg.test(fullText)) return false;
                } else {
                    if (fullTextWithRawCode.indexOf(term) === -1) return false;
                }
            }
            return true;
        });

        var productTable = $('#productTable').DataTable({
            responsive: false,
            scrollX: true,
            pageLength: 10,
            order: [[1, 'asc']], // Default: ordered by # column
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search products (e.g. sup, fan, cable)..."
            },
            columnDefs: [
                { targets: [0, 1, 3, 4, 5, 9, 10, 12], searchable: false },
                { targets: 7, orderDataType: 'priority-product-search' }
            ]
        });

        // Intercept search input — filter + sort by priority order
        var $dtSearchInput = $('#productTable_filter input');
        $dtSearchInput.off('keyup.DT search.DT input.DT paste.DT cut.DT')
                      .on('input', function () {
                          productSearchTerm = $(this).val().trim().toLowerCase();

                          if (productSearchTerm) {
                              productTable.order([7, 'asc']).draw();
                          } else {
                              productTable.order([[1, 'asc']]).draw();
                          }
                      });

        // Move Brand Filter next to DataTables search input
        if ($('#brandFilterContainer').length && $('#productTable_filter').length) {
            $('#productTable_filter').addClass('d-flex align-items-center justify-content-end flex-wrap');
            $('#productTable_filter').prepend($('#brandFilterContainer').show());
        }

        // Brand filter change handler
        $('#brandFilterSelect').on('change', function () {
            selectedBrand = ($(this).val() || '').trim();
            if (selectedBrand) {
                $('#clearBrandFilterBtn').show();
                $(this).css({
                    'border-color': '#1e3a5f',
                    'background-color': '#f8fafc',
                    'color': '#0f172a',
                    'font-weight': '600'
                });
            } else {
                $('#clearBrandFilterBtn').hide();
                $(this).css({
                    'border-color': '#cbd5e1',
                    'background-color': '#ffffff',
                    'color': '#1e293b',
                    'font-weight': '500'
                });
            }
            productTable.draw();
        });

        // Clear Brand filter button
        $('#clearBrandFilterBtn').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            $('#brandFilterSelect').val('').trigger('change');
        });

        // URL query parameter support for brand & brand_id
        var urlParams = new URLSearchParams(window.location.search);
        var urlBrand = urlParams.get('brand');
        var urlBrandId = urlParams.get('brand_id');

        if (urlBrand) {
            var matched = false;
            $('#brandFilterSelect option').each(function () {
                if ($(this).val().toLowerCase() === urlBrand.toLowerCase()) {
                    $('#brandFilterSelect').val($(this).val()).trigger('change');
                    matched = true;
                    return false;
                }
            });
            if (!matched) {
                $('#brandFilterSelect').val(urlBrand).trigger('change');
            }
        } else if (urlBrandId) {
            var $opt = $('#brandFilterSelect option[data-brand-id="' + urlBrandId + '"]');
            if ($opt.length) {
                $('#brandFilterSelect').val($opt.val()).trigger('change');
            }
        }
    }

    // ===== Select All =====
    $('#selectAll').on('click', function () {
        $('.selectProduct').prop('checked', this.checked);
    });

    // ===== Multi-Select Branch Filter for Super Admin =====
    if ($('#branchFilter').length) {
        $('#branchFilter').select2({
            placeholder: "🌐 All Branches (Click to select)",
            allowClear: false,
            width: '100%',
            closeOnSelect: true
        });

        $('#branchFilter').on('change', function () {
            var selected = $(this).val(); // array of IDs e.g. ["1", "2"]
            var url = new URL(window.location.href);
            
            // Remove previous branch query parameters
            url.searchParams.delete('branch_ids[]');
            url.searchParams.delete('branch_ids');
            url.searchParams.delete('branch_id');

            if (selected && selected.length > 0) {
                selected.forEach(function (id) {
                    url.searchParams.append('branch_ids[]', id);
                });
            }

            window.location.href = url.toString();
        });

        $('#clearBranchFilter').on('click', function () {
            var url = new URL(window.location.href);
            url.searchParams.delete('branch_ids[]');
            url.searchParams.delete('branch_ids');
            url.searchParams.delete('branch_id');
            window.location.href = url.toString();
        });
    }

    // --- DROPDOWN CLIPPING FIX ---
    var closeTimer;

    function openDropdown($el) {
        var $dropdown = $el.data('dropdown-menu');
        if (!$dropdown || $dropdown.length === 0) {
            $dropdown = $el.closest('.btn-group').find('.dropdown-menu');
            $el.data('dropdown-menu', $dropdown);
        }
        if (!$dropdown || $dropdown.length === 0) return;

        $('.dropdown-appended').not($dropdown).hide();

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

    // Open on Click
    $(document).on('click', '.dropdown-toggle', function (e) {
        e.stopPropagation();
        openDropdown($(this));
    });

    // Close when clicking outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('.dropdown-toggle').length && !$(e.target).closest('.dropdown-menu').length) {
            $('.dropdown-appended').hide();
        }
    });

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

});

// ===== Product View Modal (Bootstrap 4 compatible) =====
$(document).on('click', '.viewProductBtn', function () {
    var productId = $(this).data('id');

    // Reset modal state
    $('#pvm_header_sub').text('Loading...');
    $('#pvm_item_name').text('...');
    $('#pvm_image').hide();
    $('#pvm_no_image').show();
    $('#pvm_color').html('-');
    $('#pvm_low_stock_alert').hide();
    $('#productViewModal .standard-field').removeClass('d-show');
    $('#productViewModal .customize-field').removeClass('d-show');

    // ✅ Bootstrap 4: Use data-dismiss="modal" and jQuery .modal()
    $('#productViewModal').modal('show');

    $.ajax({
        url: '{{ url("productview") }}/' + productId,
        type: 'GET',
        success: function (p) {

            // Header & Item Name & Hero Banner Info
            var itemCode     = p.item_code || '-';
            var itemName     = p.item_name || '-';
            var brandName    = p.brand ? p.brand.name : '';
            var categoryName = p.category_relation ? p.category_relation.name : '';
            var subCatName   = p.sub_category_relation ? p.sub_category_relation.name : '';

            var subText = itemCode + (itemName ? ' | ' + itemName : '') + (brandName ? ' (' + brandName + ')' : '');
            $('#pvm_header_sub').text(subText);
            $('#pvm_item_name').text(itemName);
            $('#pvm_item_code').text(itemCode);
            $('#pvm_brand_badge').text(brandName ? brandName : 'No Brand');

            var heroCatSub = (categoryName || '-') + (subCatName ? ' › ' + subCatName : '');
            $('#pvm_hero_cat_sub').text(heroCatSub);

            // Stock
            var stock    = parseFloat(p.stock ? p.stock.qty : 0);
            if (p.has_variants && p.variants && p.variants.length > 0) {
                var vTotal = p.variants.reduce(function(sum, v) {
                    return sum + parseFloat(v.stock_qty || 0);
                }, 0);
                if (vTotal > stock) {
                    stock = vTotal;
                }
            }
            var alertQty = parseFloat(p.alert_quantity || 0);
            var ppp = parseFloat(p.piece_per_pack || 1);
            if (ppp > 1) {
                var ctn = Math.floor(Math.abs(stock) / ppp);
                var loose = Math.round((Math.abs(stock) - (ctn * ppp)) * 100) / 100;
                var parts = [];
                var unitLabel = (p.unit && /carton/i.test(p.unit.name)) ? 'Ctn' : (p.unit ? p.unit.name : 'Ctn');
                if (ctn > 0) parts.push(ctn + ' ' + unitLabel);
                if (loose > 0 || parts.length === 0) {
                    var lStr = (loose % 1 === 0) ? loose : loose.toFixed(2);
                    parts.push(lStr + ' Pcs');
                }
                var formattedStock = (stock < 0 ? '-' : '') + parts.join(' + ');
                $('#pvm_stock').text(formattedStock);
                $('#pvm_unit_label').html('<small style="font-size:11px; color:#64748b; font-weight:600;">(' + stock.toLocaleString() + ' Pcs)</small>');
            } else {
                $('#pvm_stock').text(stock.toLocaleString());
                $('#pvm_unit_label').text(p.unit ? p.unit.name : 'pcs');
            }
            if (ppp > 1 && alertQty > 0) {
                var actn = Math.floor(alertQty / ppp);
                var aloose = Math.round((alertQty - (actn * ppp)) * 100) / 100;
                var aParts = [];
                var unitLabel = (p.unit && /carton/i.test(p.unit.name)) ? 'Ctn' : (p.unit ? p.unit.name : 'Ctn');
                if (actn > 0) aParts.push(actn + ' ' + unitLabel);
                if (aloose > 0 || aParts.length === 0) {
                    var alStr = (aloose % 1 === 0) ? aloose : aloose.toFixed(2);
                    aParts.push(alStr + ' Pcs');
                }
                $('#pvm_alert_qty').text(aParts.join(' + '));
            } else {
                $('#pvm_alert_qty').text(alertQty);
            }

            if (alertQty > 0 && stock <= alertQty) { $('#pvm_low_stock_alert').show(); }

            // Pricing
            $('#pvm_wholesale').text('PKR ' + parseFloat(p.wholesale_price || 0).toLocaleString());
            $('#pvm_retail').text('PKR ' + parseFloat(p.price || 0).toLocaleString());

            // Image (robust handling)
            if (p.image && p.image !== '') {
                var imgSrc = p.image;
                if (!imgSrc.startsWith('http') && !imgSrc.startsWith('/')) {
                    if (imgSrc.startsWith('uploads/')) {
                        imgSrc = '{{ asset("") }}' + imgSrc;
                    } else {
                        imgSrc = '{{ asset("uploads/products") }}/' + imgSrc;
                    }
                }
                $('#pvm_image')
                    .attr('src', imgSrc)
                    .off('error')
                    .on('error', function() {
                        $(this).hide();
                        $('#pvm_no_image').show();
                    })
                    .show();
                $('#pvm_no_image').hide();
            } else {
                $('#pvm_image').hide();
                $('#pvm_no_image').show();
            }

            // Classification
            $('#pvm_item_code').text(p.item_code || '-');
            $('#pvm_branch').text(p.branch ? p.branch.name : '-');
            $('#pvm_category').text(p.category_relation ? p.category_relation.name : '-');
            $('#pvm_subcategory').text(p.sub_category_relation ? p.sub_category_relation.name : '-');
            $('#pvm_brand').text(p.brand ? p.brand.name : '-');

            // Identification
            $('#pvm_barcode').text(p.barcode_path || '-');
            $('#pvm_model').text(p.model || '-');
            $('#pvm_hs_code').text(p.hs_code || '-');

            // Colors (robust handling)
            var rawColor = p.color;
            var colorList = [];
            if (rawColor) {
                if (Array.isArray(rawColor)) {
                    colorList = rawColor;
                } else if (typeof rawColor === 'string') {
                    var trimmed = rawColor.trim();
                    if (trimmed.startsWith('[') && trimmed.endsWith(']')) {
                        try {
                            var parsed = JSON.parse(trimmed);
                            if (Array.isArray(parsed)) colorList = parsed;
                            else if (parsed) colorList = [parsed];
                        } catch(e) {
                            colorList = trimmed.replace(/^\[|\]$/g, '').split(',');
                        }
                    } else if (trimmed.indexOf(',') > -1) {
                        colorList = trimmed.split(',');
                    } else if (trimmed !== '' && trimmed !== 'null' && trimmed !== '-') {
                        colorList = [trimmed];
                    }
                }
            }

            colorList = colorList
                .map(function(c) { return (typeof c === 'string') ? c.trim().replace(/^"|"$/g, '') : c; })
                .filter(function(c) { return c && c !== 'null' && c !== 'undefined' && c !== '' && c !== '-'; });

            if (colorList.length > 0) {
                var colorHtml = colorList.map(function(c) {
                    return '<span class="color-badge">' + c + '</span>';
                }).join(' ');
                $('#pvm_color').html(colorHtml);
            } else {
                $('#pvm_color').html('<span class="text-muted" style="font-size: 11px;">-</span>');
            }

            // Packaging
            var rawPackType = (p.pack_type && p.pack_type.trim() !== '') ? p.pack_type.trim() : 'Standard';
            var isCustomize = rawPackType.toLowerCase() === 'customize';
            $('#pvm_pack_type').text(isCustomize ? 'Customize' : 'Standard');
            if (isCustomize) {
                $('#pvm_pack_type').removeClass('badge-info').addClass('badge-primary');
            } else {
                $('#pvm_pack_type').removeClass('badge-primary').addClass('badge-info');
            }
            $('#pvm_unit').text(p.unit ? p.unit.name : '-');
            
            var packQty = parseFloat(p.pack_qty || 0);
            var ppp = parseFloat(p.piece_per_pack || 0);
            var loosePcs = parseFloat(p.loose_piece || 0);

            if (isCustomize || ppp > 0 || packQty > 0 || loosePcs > 0) {
                $('#pvm_pack_qty').text(packQty > 0 ? (packQty % 1 === 0 ? packQty : packQty.toFixed(2)) : '-');
                $('#pvm_piece_per_pack').text(ppp > 0 ? (ppp % 1 === 0 ? ppp : ppp.toFixed(2)) + ' Pcs' : '-');
                $('#pvm_loose_piece').text(loosePcs > 0 ? (loosePcs % 1 === 0 ? loosePcs : loosePcs.toFixed(2)) + ' Pcs' : '-');
                $('#productViewModal .customize-field').addClass('d-show');
            } else {
                $('#pvm_pack_qty').text('-');
                $('#pvm_piece_per_pack').text('-');
                $('#pvm_loose_piece').text('-');
                $('#productViewModal .customize-field').removeClass('d-show');
            }

            // Variants & Color-wise Stock breakdown
            if (p.has_variants && p.variants && p.variants.length > 0) {
                $('#pvm_variants_container').show();
                $('#pvm_variants_count').text(p.variants.length + ' Variants');
                var vHtml = '';
                p.variants.forEach(function(v, idx) {
                    var stockQty = parseFloat(v.stock_qty || 0);
                    var stockBadge = stockQty > 0 
                        ? '<span class="badge" style="background:#dcfce7; color:#15803d; font-size:11px; font-weight:700; padding:3px 8px; border-radius:5px; border:1px solid #bbf7d0;"><i class="fas fa-check-circle mr-1"></i>' + stockQty + ' In Stock</span>'
                        : '<span class="badge" style="background:#fee2e2; color:#b91c1c; font-size:11px; font-weight:700; padding:3px 8px; border-radius:5px; border:1px solid #fecaca;"><i class="fas fa-times-circle mr-1"></i>0 Sold Out</span>';

                    var vWholesale = parseFloat(v.wholesale_price || p.wholesale_price || 0);
                    var vPrice = parseFloat(v.retail_price || p.price || 0);

                    var vVariantName = v.variant_name || v.color || '-';
                    vHtml += '<tr>' +
                        '<td class="text-muted">' + (idx + 1) + '</td>' +
                        '<td class="text-left font-weight-bold text-dark">' + vVariantName + '</td>' +
                        '<td class="text-left font-weight-bold text-secondary"><span class="color-badge" style="background:#f1f5f9; border-color:#cbd5e1;">' + (v.color || '-') + '</span></td>' +
                        '<td class="font-weight-600 text-secondary">' + (v.barcode || '-') + '</td>' +
                        '<td class="font-weight-bold text-dark">PKR ' + vWholesale.toLocaleString() + '</td>' +
                        '<td class="font-weight-bold text-success">PKR ' + vPrice.toLocaleString() + '</td>' +
                        '<td>' + stockBadge + '</td>' +
                    '</tr>';
                });
                $('#pvm_variants_tbody').html(vHtml);
            } else {
                $('#pvm_variants_container').hide();
                $('#pvm_variants_tbody').empty();
            }

            // Edit link — opens the Opening Stock Edit page for this product
            $('#pvm_edit_btn').attr('href', '{{ url("opening-stocks") }}/' + p.id + '/edit');
        },
        error: function (xhr) {
            $('#productViewModal').modal('hide');
            Swal.fire('Error', 'Could not load product. (Status: ' + xhr.status + ')', 'error');
        }
    });
});
// ==================== CLICK HANDLER FOR STOCK LOCATION BREAKDOWN ====================
$(document).on('click', '.stock-location-badge', function(e) {
    e.stopPropagation();
    var productId = $(this).data('product-id');
    if (!productId) return;

    // Reset modal state
    $('#slm_product_name').text('Loading product...');
    $('#slm_item_code').text('...');
    $('#slm_brand_cat').text('...');
    $('#slm_total_stock').text('...');
    $('#slm_locations_list').empty().hide();
    $('#slm_loading').show();

    $('#stockLocationModal').modal('show');

    $.ajax({
        url: '{{ url("products") }}/' + productId + '/location-stock',
        type: 'GET',
        success: function(res) {
            $('#slm_loading').hide();
            $('#slm_product_name').text(res.product_name || '-').attr('title', res.product_name || '');
            $('#slm_item_code').text(res.item_code || '-');
            var meta = (res.category || '-') + (res.brand ? ' • ' + res.brand : '');
            $('#slm_brand_cat').text(meta);
            $('#slm_total_stock').text(res.total_formatted || '0');

            var html = '';
            if (res.locations && res.locations.length > 0) {
                res.locations.forEach(function(loc) {
                    var isShop = loc.type === 'Shop';
                    var iconClass = isShop ? 'fa-store text-primary' : 'fa-warehouse text-warning';
                    var bgClass = isShop ? 'slm-icon-shop' : 'slm-icon-wh';
                    var typeBadge = isShop
                        ? '<span class="badge" style="background:#eff6ff; color:#1d4ed8; font-size:9.5px; font-weight:600; padding:2px 6px; border-radius:4px;">Shop Counter</span>'
                        : '<span class="badge" style="background:#fffbeb; color:#b45309; font-size:9.5px; font-weight:600; padding:2px 6px; border-radius:4px;">Godown / Warehouse</span>';

                    var qtyBadge = loc.quantity < 0
                        ? '<span class="badge" style="background:#fee2e2; color:#b91c1c; font-size:12px; font-weight:700; padding:4px 9px; border-radius:6px; border:1px solid #fecaca;">' + loc.formatted + '</span>'
                        : '<span class="badge" style="background:#dcfce7; color:#15803d; font-size:12px; font-weight:700; padding:4px 9px; border-radius:6px; border:1px solid #bbf7d0;">' + loc.formatted + '</span>';

                    var pcsSubtitle = (loc.quantity > 0 && res.piece_per_pack > 1)
                        ? '<div style="font-size:10px; color:#64748b; margin-top:2px; font-weight:500;">' + loc.pieces + '</div>'
                        : '';

                    html += '<div class="slm-loc-card">' +
                                '<div class="d-flex align-items-center" style="gap:10px; min-width:0;">' +
                                    '<div class="slm-loc-icon ' + bgClass + '">' +
                                        '<i class="fas ' + iconClass + '"></i>' +
                                    '</div>' +
                                    '<div style="min-width:0;">' +
                                        '<div class="font-weight-bold text-dark text-truncate" style="font-size:12.5px;" title="' + loc.location_name + '">' + loc.location_name + '</div>' +
                                        '<div class="d-flex align-items-center mt-0.5" style="gap:5px;">' +
                                            typeBadge +
                                        '</div>' +
                                    '</div>' +
                                '</div>' +
                                '<div class="text-right flex-shrink-0 ms-2">' +
                                    qtyBadge +
                                    pcsSubtitle +
                                '</div>' +
                            '</div>';
                });
            } else {
                html = '<div class="text-center py-4 px-3" style="background:#ffffff; border:1px dashed #cbd5e1; border-radius:8px;">' +
                           '<div style="width:36px; height:36px; border-radius:50%; background:#f1f5f9; display:inline-flex; align-items:center; justify-content:center; margin-bottom:8px;">' +
                               '<i class="fas fa-box-open text-muted" style="font-size:16px;"></i>' +
                           '</div>' +
                           '<div class="font-weight-bold text-dark" style="font-size:12px;">No Available Stock</div>' +
                           '<div class="text-muted" style="font-size:10.5px; margin-top:2px;">This product is currently not in stock at any warehouse or shop counter.</div>' +
                       '</div>';
            }

            $('#slm_locations_list').html(html).show();
        },
        error: function(xhr) {
            $('#slm_loading').hide();
            $('#slm_locations_list').html('<div class="text-center text-danger py-3" style="font-size:12px;"><i class="fas fa-exclamation-triangle mr-1"></i> Could not load location stock details.</div>').show();
        }
    });
});
// ==================== DELETE PRODUCT HANDLER ====================
$(document).on('click', '.btn-delete-product', function(e) {
    e.preventDefault();
    var productId = $(this).data('id');
    var productName = $(this).data('name') || 'this product';
    var $row = $(this).closest('tr');

    if (!productId) return;

    var deleteUrl = '{{ url("products") }}/' + productId;

    var doDelete = function() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Checking & Deleting...',
                text: 'Validating transactions and deleting product...',
                allowOutsideClick: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });
        }

        $.ajax({
            url: deleteUrl,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: res.message || 'Product deleted successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        alert(res.message || 'Product deleted successfully.');
                    }
                    $row.fadeOut(350, function() {
                        $(this).remove();
                    });
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Cannot Delete Product',
                            text: res.message || 'Product cannot be deleted.'
                        });
                    } else {
                        alert(res.message || 'Product cannot be deleted.');
                    }
                }
            },
            error: function(xhr) {
                var errorMsg = 'Could not delete product.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Cannot Delete Product',
                        text: errorMsg
                    });
                } else {
                    alert(errorMsg);
                }
            }
        });
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete Product?',
            text: 'Are you sure you want to delete "' + productName + '"? (Sirf wohi product delete hoga jiski koi sale, purchase ya opening stock na ho)',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Delete It',
            cancelButtonText: 'Cancel'
        }).then(function(result) {
            if (result.isConfirmed) {
                doDelete();
            }
        });
    } else {
        if (confirm('Are you sure you want to delete "' + productName + '"?\n\nNote: Products with sales, purchases, or opening stock cannot be deleted.')) {
            doDelete();
        }
    }
});

/* ─── Clean Full-Page Product Catalog Preview & Excel Export ─── */
window.openProductPreview = function() {
    var dt = $.fn.dataTable.isDataTable('#productTable') ? $('#productTable').DataTable() : null;
    var rowNodes = dt ? dt.rows({ search: 'applied' }).nodes() : $('#productTable tbody tr');

    if (!rowNodes || rowNodes.length === 0) {
        alert('No products found to preview.');
        return;
    }

    // Determine current branch text
    var branchNames = [];
    if ($('#branchFilter').length && $('#branchFilter').val() && $('#branchFilter').val().length) {
        $('#branchFilter option:selected').each(function() {
            branchNames.push($(this).text().trim());
        });
    }
    var branchStr = branchNames.length ? branchNames.join(', ') : 'All Branches';
    var searchTerm = dt ? dt.search() : '';
    var dateStr = new Date().toLocaleDateString('en-PK', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });

    var previewRowsHtml = '';
    var exportData = [];
    var inStockCount = 0;
    var outOfStockCount = 0;
    var totalProducts = 0;

    $(rowNodes).each(function() {
        var $tr = $(this);
        var cells = $tr.children('td');
        if (cells.length < 10) return; // skip empty placeholder rows

        totalProducts++;
        var code = $tr.find('.item-code-pill').text().trim() || cells.eq(2).text().trim();
        
        // Stock cell
        var stockClone = cells.eq(3).clone();
        stockClone.find('.stock-location-badge').removeAttr('data-product-id').css('cursor', 'default');
        var stockHtml = stockClone.html().trim();
        var stockText = stockClone.text().replace(/\s+/g, ' ').trim();

        // Status cell
        var statusClone = cells.eq(4).clone();
        var statusHtml = statusClone.html().trim();
        var statusText = statusClone.text().replace(/\s+/g, ' ').trim();
        if (statusText.toLowerCase().includes('in stock') || statusText.toLowerCase().includes('primary')) {
            inStockCount++;
        } else {
            outOfStockCount++;
        }

        // Category
        var catMain = $tr.find('.cat-main').text().trim() || cells.eq(6).find('.cat-main').text().trim() || '-';
        var catSub = $tr.find('.cat-sub').text().trim() || cells.eq(6).find('.cat-sub').text().trim() || '-';
        var catText = (catSub && catSub !== '-') ? (catMain + ' / ' + catSub) : catMain;

        // Item Name & Origin
        var itemName = $tr.find('.item-name-text').clone().children().remove().end().text().trim() || cells.eq(7).find('.item-name-text').text().trim() || cells.eq(7).text().trim();
        var hasVariants = $tr.find('.item-name-text').find('.fa-palette').length > 0;
        var originBranch = cells.eq(7).find('div').filter(function() { return $(this).text().includes('Origin:'); }).text().trim();

        var model = cells.eq(8).text().trim() || '-';
        var price = $tr.find('.price-cell').text().trim() || cells.eq(9).text().trim();
        var alertQty = cells.eq(10).text().trim() || '0';
        var brand = cells.eq(11).text().trim() || '-';

        previewRowsHtml += `
            <tr>
                <td style="text-align:center; font-weight:700; color:#475569;">${totalProducts}</td>
                <td style="font-family:monospace; font-weight:800; color:#000000; white-space:nowrap;">${code}</td>
                <td>
                    <div style="font-weight:800; color:#000000; font-size:12px;">${itemName} ${hasVariants ? '<span style="font-size:9.5px; font-weight:700; background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd; border-radius:4px; padding:1px 5px; margin-left:4px;">Variants</span>' : ''}</div>
                    ${originBranch ? `<div style="color:#64748b; font-size:10px; margin-top:2px;">${originBranch}</div>` : ''}
                </td>
                <td style="font-size:11px; color:#1e293b;">${catText}</td>
                <td style="font-size:11px; color:#1e293b; font-weight:600;">${brand}</td>
                <td style="font-size:11px; color:#475569;">${model}</td>
                <td style="font-size:11px;">${stockHtml}</td>
                <td style="text-align:center;">${statusHtml}</td>
                <td style="text-align:right; font-family:monospace; font-weight:800; color:#000000; font-size:12px; white-space:nowrap;">${price}</td>
                <td style="text-align:center; font-weight:700; color:#475569;">${alertQty}</td>
            </tr>
        `;

        exportData.push({
            index: totalProducts,
            code: code,
            name: itemName + (hasVariants ? ' (Variants)' : ''),
            category: catMain,
            subCategory: catSub,
            brand: brand,
            model: model,
            stock: stockText,
            status: statusText,
            price: price.replace(/[^0-9.]/g, ''),
            alertQty: alertQty
        });
    });

    var fullTitle = 'Product Catalog & Inventory List';
    var brandName = $('#brandFilterSelect').val();
    if (brandName === '__NO_BRAND__') brandName = 'Unbranded';
    var periodStr = `Generated On: ${dateStr} | Branch: ${branchStr}` + (brandName ? ` | Brand: ${brandName}` : '') + (searchTerm ? ` | Filter: "${searchTerm}"` : '');

    var summaryHtml = `
        <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:16px; background:#f8fafc; border:1.5px solid #cbd5e1; border-radius:6px; padding:10px 16px;">
            <div>
                <span style="font-size:10.5px; font-weight:700; color:#64748b; text-transform:uppercase;">Total Products:</span>
                <span style="font-size:14px; font-weight:800; color:#0f172a; margin-left:6px;">${totalProducts}</span>
            </div>
            <div>
                <span style="font-size:10.5px; font-weight:700; color:#047857; text-transform:uppercase;">In-Stock Items:</span>
                <span style="font-size:14px; font-weight:800; color:#047857; margin-left:6px;">${inStockCount}</span>
            </div>
            <div>
                <span style="font-size:10.5px; font-weight:700; color:#dc2626; text-transform:uppercase;">No/Out Stock:</span>
                <span style="font-size:14px; font-weight:800; color:#dc2626; margin-left:6px;">${outOfStockCount}</span>
            </div>
        </div>
    `;

    var tableHtml = `
        <table id="previewTable">
            <thead>
                <tr>
                    <th style="width:35px; text-align:center;">#</th>
                    <th style="width:105px;">Item Code</th>
                    <th>Product / Item Details</th>
                    <th style="width:140px;">Category</th>
                    <th style="width:100px;">Brand</th>
                    <th style="width:90px;">Model</th>
                    <th style="width:140px;">Stock</th>
                    <th style="width:95px; text-align:center;">Status</th>
                    <th style="width:105px; text-align:right;">Price</th>
                    <th style="width:65px; text-align:center;">Alert</th>
                </tr>
            </thead>
            <tbody>
                ${previewRowsHtml}
            </tbody>
        </table>
    `;

    var win = window.open('', '_blank');
    if (win) {
        win.document.write(`<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${fullTitle}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 24px 20px 60px 20px;
            background: #f8fafc;
            color: #000;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .action-toolbar {
            max-width: 1400px;
            margin: 0 auto 14px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .report-badge {
            font-size: 13.5px;
            font-weight: 700;
            color: #1e3a5f;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 15px;
            font-size: 12.5px;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-action:hover { background: #f1f5f9; }
        .btn-excel-action {
            background: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        .btn-excel-action:hover {
            background: #d1fae5;
            border-color: #059669;
        }
        .btn-primary-action { background: #1e3a5f; color: #fff; border-color: #1e3a5f; }
        .btn-primary-action:hover { background: #0f1f38; }

        .normal-page-card {
            max-width: 1400px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 1px 8px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            padding: 28px 32px;
            box-sizing: border-box;
        }

        .preview-header {
            margin-bottom: 16px;
        }
        .preview-company {
            font-size: 15px;
            font-weight: 900;
            letter-spacing: 0.04em;
            color: #000000;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .preview-title {
            font-size: 22px;
            font-weight: 900;
            color: #000000;
            margin-bottom: 3px;
            letter-spacing: -0.01em;
        }
        .preview-period {
            font-size: 12px;
            color: #1e293b;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .preview-divider {
            border-bottom: 2.5px solid #000000;
            margin-bottom: 14px;
        }

        #previewTable {
            width: 100% !important;
            border-collapse: collapse !important;
            border: 2px solid #000000 !important;
            color: #000000 !important;
            font-size: 11.5px !important;
        }
        #previewTable thead th {
            background: #f1f5f9 !important;
            color: #000000 !important;
            font-weight: 800 !important;
            font-size: 11px !important;
            border: 1.5px solid #000000 !important;
            padding: 8px 10px !important;
            text-transform: uppercase !important;
        }
        #previewTable tbody td {
            border: 1.5px solid #334155 !important;
            color: #000000 !important;
            font-weight: 600 !important;
            padding: 7px 10px !important;
            vertical-align: middle !important;
        }

        .badge-in-stock, .badge-primary-role {
            font-family: inherit;
            font-size: 10px; font-weight: 800;
            padding: 3px 7px; border-radius: 4px;
            background: #d1fae5 !important;
            color: #065f46 !important;
            border: 1.5px solid #059669 !important;
            display: inline-block;
        }
        .badge-no-stock, .badge-secondary-role {
            font-family: inherit;
            font-size: 10px; font-weight: 800;
            padding: 3px 7px; border-radius: 4px;
            background: #fef3c7 !important;
            color: #92400e !important;
            border: 1.5px solid #d97706 !important;
            display: inline-block;
        }
        .badge-qty {
            font-size: 11px; font-weight: 700;
            padding: 2px 7px; border-radius: 4px;
            background: #f1f5f9; color: #0f172a;
            border: 1px solid #cbd5e1;
            display: inline-block;
        }
        .badge-no-qty {
            font-size: 10px; font-weight: 700;
            padding: 2px 7px; border-radius: 4px;
            background: #fee2e2; color: #991b1b;
            border: 1px solid #fca5a5;
            display: inline-block;
        }
        .branch-stock-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 2px;
            font-size: 10.5px;
        }
        .branch-stock-name {
            font-weight: 700;
            color: #334155;
        }

        @media print {
            @page {
                size: auto;
                margin: 0mm !important;
            }
            html, body {
                background: #fff !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }
            .action-toolbar, .no-print {
                display: none !important;
            }
            .normal-page-card {
                border: none !important;
                box-shadow: none !important;
                padding: 10mm 12mm 10mm 12mm !important;
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                box-sizing: border-box !important;
            }
        }
    </style>
</head>
<body>
    <div class="action-toolbar no-print">
        <div class="report-badge">
            <i class="fas fa-boxes"></i>
            <span>${fullTitle} (${totalProducts} Products)</span>
        </div>
        <div style="display: flex; gap: 8px;">
            <button id="btnExportExcel" class="btn-action btn-excel-action" title="Download Excel (CSV)">
                <i class="fas fa-file-excel text-success"></i> Export Excel
            </button>
            <button class="btn-action btn-primary-action" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
            <button class="btn-action" onclick="window.close()">
                <i class="fas fa-times"></i> Close Tab
            </button>
        </div>
    </div>
    <div class="normal-page-card">
        <div class="preview-header">
            <div class="preview-company">AMEEN & SONS CORPORATE ERP</div>
            <div class="preview-title">Product Catalog & Inventory List</div>
            <div class="preview-period">${periodStr}</div>
            <div class="preview-divider"></div>
        </div>
        ${summaryHtml}
        ${tableHtml}
    </div>
</body>
</html>`);
        win.document.close();

        // Attach Export to Excel cleanly via injected script
        var s = win.document.createElement('script');
        s.textContent = `
            var exportRows = ${JSON.stringify(exportData)};
            document.getElementById('btnExportExcel').addEventListener('click', function() {
                var headers = ["#", "Item Code", "Item Name", "Category", "Sub Category", "Brand", "Model", "Stock", "Status", "Price (PKR)", "Alert Qty"];
                var csvLines = [headers.join(',')];
                exportRows.forEach(function(r) {
                    var line = [
                        r.index,
                        '"' + (r.code || '').replace(/"/g, '""') + '"',
                        '"' + (r.name || '').replace(/"/g, '""') + '"',
                        '"' + (r.category || '').replace(/"/g, '""') + '"',
                        '"' + (r.subCategory || '').replace(/"/g, '""') + '"',
                        '"' + (r.brand || '').replace(/"/g, '""') + '"',
                        '"' + (r.model || '').replace(/"/g, '""') + '"',
                        '"' + (r.stock || '').replace(/"/g, '""') + '"',
                        '"' + (r.status || '').replace(/"/g, '""') + '"',
                        '"' + (r.price || '').replace(/"/g, '""') + '"',
                        '"' + (r.alertQty || '').replace(/"/g, '""') + '"'
                    ];
                    csvLines.push(line.join(','));
                });
                var csvBlob = new Blob(["\\uFEFF" + csvLines.join('\\r\\n')], { type: 'text/csv;charset=utf-8;' });
                var url = URL.createObjectURL(csvBlob);
                var link = document.createElement('a');
                link.href = url;
                link.download = 'Product_Catalog_' + new Date().toISOString().slice(0, 10) + '.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
        `;
        win.document.body.appendChild(s);
        win.focus();
        return;
    }
    window.print();
};
</script>
@endsection
