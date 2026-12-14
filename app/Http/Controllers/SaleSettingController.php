<?php

namespace App\Http\Controllers;

use App\Models\SaleSetting;
use Illuminate\Http\Request;

class SaleSettingController extends Controller
{
    /**
     * Display the sale screen settings page.
     */
    public function index()
    {
        $settings = SaleSetting::getSettings();
        return view('admin_panel.sale.settings', compact('settings'));
    }

    /**
     * Update the sale screen settings.
     */
    public function update(Request $request)
    {
        $settings = SaleSetting::getSettings();

        $data = [
            'show_gst' => $request->has('show_gst'),
            'show_line_discount' => $request->has('show_line_discount'),
            'show_overall_discount' => $request->has('show_overall_discount'),
            'show_watt' => $request->has('show_watt'),
            'show_purchase_watt' => $request->has('show_purchase_watt'),
            'show_received_account' => $request->has('show_received_account'),
            'show_delivery_remaining_qty' => $request->has('show_delivery_remaining_qty'),
            'show_print_column' => $request->has('show_print_column'),
            'show_today_all_buttons' => $request->has('show_today_all_buttons'),
            'warehouse_mode' => $request->input('warehouse_mode', 'global') === 'product_wise' ? 'product_wise' : 'global',
            'receipt_voucher_mode' => in_array($request->input('receipt_voucher_mode'), ['standard', 'single_table']) ? $request->input('receipt_voucher_mode') : 'standard',
            'customer_ledger_balance_mode' => in_array($request->input('customer_ledger_balance_mode'), ['invoice_wise', 'product_wise']) ? $request->input('customer_ledger_balance_mode') : 'invoice_wise',
        ];

        // Invoice customization settings
        if ($request->has('invoice_company_name')) {
            $data['invoice_company_name'] = $request->input('invoice_company_name');
            $data['invoice_tagline'] = $request->input('invoice_tagline');
            $data['invoice_sub_description'] = $request->input('invoice_sub_description');
            $data['invoice_contacts_left'] = $request->input('invoice_contacts_left');
            $data['invoice_contacts_right'] = $request->input('invoice_contacts_right');
            $data['invoice_primary_color'] = $request->input('invoice_primary_color', '#c23321');
            $data['invoice_text_color'] = $request->input('invoice_text_color', '#000000');
            $data['invoice_terms_notes'] = $request->input('invoice_terms_notes');
            $data['invoice_branch_1'] = $request->input('invoice_branch_1');
            $data['invoice_branch_2'] = $request->input('invoice_branch_2');
            $data['invoice_footer_credit'] = $request->input('invoice_footer_credit');
            $data['invoice_min_rows'] = (int) $request->input('invoice_min_rows', 16);
            $data['invoice_show_watermark'] = $request->has('invoice_show_watermark');
            if ($request->has('invoice_customer_name_format')) {
                $data['invoice_customer_name_format'] = $request->input('invoice_customer_name_format', 'both');
            }
            if ($request->has('invoice_title_type')) {
                $data['invoice_title_type'] = $request->input('invoice_title_type', 'invoice');
            }
            if ($request->has('invoice_no_format')) {
                $data['invoice_no_format'] = $request->input('invoice_no_format', 'full');
            }
        }

        // Handle invoice logo upload
        if ($request->hasFile('invoice_logo')) {
            $file = $request->file('invoice_logo');
            $filename = 'invoice_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/invoice'), $filename);
            $data['invoice_logo'] = 'uploads/invoice/' . $filename;
        } elseif ($request->boolean('remove_invoice_logo')) {
            $data['invoice_logo'] = null;
        }

        $settings->update($data);

        return redirect()->route('sale.settings.index')
            ->with('success', 'Sale Screen & Invoice Settings updated successfully!');
    }

    /**
     * Quick AJAX update for invoice display styles (customer name, pcs, invoice title, invoice no format).
     */
    public function updateCustomerNameFormat(Request $request)
    {
        $request->validate([
            'format'                    => 'nullable|in:both,urdu,english',
            'pcs_format'                => 'nullable|in:pcs,number',
            'invoice_title_type'        => 'nullable|in:invoice,estimate',
            'invoice_no_format'         => 'nullable|in:full,number',
            'invoice_price_rate_format' => 'nullable|in:both,price_only',
        ]);

        $settings = SaleSetting::getSettings();
        $updates = [];
        if ($request->filled('format')) {
            $updates['invoice_customer_name_format'] = $request->input('format');
        }
        if ($request->filled('pcs_format')) {
            $updates['invoice_pcs_format'] = $request->input('pcs_format');
        }
        if ($request->filled('invoice_title_type')) {
            $updates['invoice_title_type'] = $request->input('invoice_title_type');
        }
        if ($request->filled('invoice_no_format')) {
            $updates['invoice_no_format'] = $request->input('invoice_no_format');
        }
        if ($request->filled('invoice_price_rate_format')) {
            $updates['invoice_price_rate_format'] = $request->input('invoice_price_rate_format');
        }

        if (!empty($updates)) {
            $settings->update($updates);
        }

        return response()->json([
            'success'                   => true,
            'message'                   => 'Display format updated successfully.',
            'format'                    => $settings->invoice_customer_name_format,
            'pcs_format'                => $settings->invoice_pcs_format,
            'invoice_title_type'        => $settings->invoice_title_type ?? 'invoice',
            'invoice_no_format'         => $settings->invoice_no_format ?? 'full',
            'invoice_price_rate_format' => $settings->invoice_price_rate_format ?? 'both',
        ]);
    }
}
