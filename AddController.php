<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\AmendedInvoiceMail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Models\Invoice;
use App\Models\ServiceCharge;

class AddController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MAIN PAGE
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        return view('add');
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH INVOICE (SELECT2)
    |--------------------------------------------------------------------------
    */
    public function search(Request $request)
    {
        $term = $request->q;

        $invoices = Invoice::where('invoice_id', 'LIKE', "%{$term}%")
            ->orWhere('guest_name', 'LIKE', "%{$term}%")
            ->orWhere('company_name', 'LIKE', "%{$term}%")
            ->orWhere('room_number', 'LIKE', "%{$term}%")
            ->limit(20)
            ->get();

        $results = [];

        foreach ($invoices as $invoice) {

            $displayName = !empty($invoice->company_name) ? $invoice->company_name : 
                   (!empty($invoice->guest_name) ? $invoice->guest_name : 'No Name');

            $results[] = [
            'id' => $invoice->invoice_id,
            'text' => $invoice->invoice_id . ' (' . $displayName . ' - Room ' . $invoice->room_number . ')'
        ];
        }

        return response()->json([
            'results' => $results
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOAD INVOICE DETAILS
    |--------------------------------------------------------------------------
    */
    public function getDetails($invoiceId)
    {
        $invoice = Invoice::where('invoice_id', $invoiceId)->first();

        if (!$invoice) {
            return response()->json([
                'success' => true,
                'success' => false,
                'message' => 'Invoice not found',

                'staff_id' => session('user_id'),
                'staff_role' => session('user_role')
            ]);
        }

        $addonTotal = ServiceCharge::where('invoice_id', $invoiceId)
            ->where('is_active', 1)
            ->sum('total_price');

        return response()->json([
            'success' => true,

            'invoice_id' => $invoice->invoice_id,
            'billing_type' => $invoice->billing_type,

            // PERSONAL
            'guest_name' => $invoice->guest_name,
            'email' => $invoice->email,

            // COMPANY
            'company_name' => $invoice->company_name,
            'company_email' => $invoice->company_email,
            'pic_name' => $invoice->pic_name,

            // ROOM
            'room_category' => $invoice->room_category,
            'room_number' => $invoice->room_number,
            'nights' => $invoice->nights,

            // PAYMENT
            'payment_method' => $invoice->payment_method,
            'payment_status' => $invoice->payment_status,

            // BILLING
            'subtotal' => $invoice->subtotal,
            'sst_amount' => $invoice->sst_amount,
            'tourism_tax' => $invoice->tourism_tax,
            'grand_total' => $invoice->grand_total,

            'invoice_date' => $invoice->invoice_date,

            // ADDONS
            'addon_total' => $addonTotal,

            // SESSION STAFF
            'staff_id' => session('user_id'), 
            'staff_role' => session('user_role')
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ADD SERVICE CHARGE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {

        $request->validate([
            'invoice_id' => 'required',
            'cart' => 'required|array|min:1'
        ]);

        $invoice = Invoice::where('invoice_id', $request->invoice_id)->first();

        if (!$invoice) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice not found.'
            ]);
        }

        /*
        if ($invoice->payment_status === 'Paid') {

            return response()->json([
                'success' => false,
                'message' => 'This invoice has already been paid.'
            ]);
        }
        */
        foreach ($request->cart as $item) {

            ServiceCharge::insert([

                'invoice_id'       => $request->invoice_id,
                'category_name'    => $item['category_name'],
                'service_name'     => $item['service_name'],
                'item_description' => $item['item_description'] ?? null,
                'quantity'         => $item['quantity'],
                'price_per_unit'   => $item['price_per_unit'],
                'total_price'      => $item['total_price'],
                'payment_method' => $item['payment_method'],
                'payment_status' => $item['payment_status'],

                'staff_id'         => session('user_id'),
                'is_active'        => 1,
                'created_at'       => now(),
                'updated_at'       => now()
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Amendments saved successfully.'
        ]);
    }

    public function getExistingServices($invoiceId)
    {
        $services = ServiceCharge::where('invoice_id', $invoiceId)
            ->where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'services' => $services
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | INVOICE SUMMARY
    |--------------------------------------------------------------------------
    */
    public function getSummary($invoiceId)
    {
        $invoice = Invoice::where('invoice_id', $invoiceId)->first();

        if (!$invoice) {

            return response()->json([
                'success' => false
            ]);
        }

        $services = ServiceCharge::where('invoice_id', $invoiceId)
            ->where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get();

        $addonTotal = $services->sum('total_price');

        $amendedGrandTotal =
            $invoice->grand_total +
            $addonTotal;

        return response()->json([

            'success' => true,

            'services' => $services,

            'original_total' => $invoice->grand_total,

            'addon_total' => $addonTotal,

            'amended_total' => $amendedGrandTotal
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REMOVE SERVICE (SOFT DELETE)
    |--------------------------------------------------------------------------
    */
    public function removeService($id)
    {
        $service = ServiceCharge::where('id', $id)
            ->first();

        if (!$service) {

            return response()->json([
                'success' => false,
                'message' => 'Service not found.'
            ]);
        }

        ServiceCharge::where('id', $id)
            ->update([
                'is_active' => 0,
                'updated_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Service removed.'
        ]);
    }

    public function generatePdf($invoiceId)
    {
        $invoice = Invoice::where('invoice_id', $invoiceId)->first();;

        if (!$invoice) {
            abort(404, 'Invoice not found');
        }

        $services = ServiceCharge::where('invoice_id', $invoiceId)
            ->where('is_active', 1)
            ->get();

        $serviceTotal = $services->sum('total_price');
        $amendedSubtotal =
            $invoice->subtotal +
            $serviceTotal;

        $amendedGrandTotal =
            $amendedSubtotal +
            $invoice->sst_amount +
            $invoice->tourism_tax;

        $staff = User::where('user_id', session('user_id'))->first();

        $data = [
            'invoice' => $invoice,
            'services' => $services,
            'addonTotal' => $serviceTotal,
            'amendedTotal' => $amendedGrandTotal,
            'generatedBy' => session('user_id')
        ];

        $pdf = Pdf::loadView(
            'amended_invoice',
            $data
        );

        return $pdf->stream(
            'Amended_Invoice_' .
            $invoiceId .
            '.pdf'
        );
    }
    public function sendInvoiceEmail($invoiceId)
    {
        $invoice = Invoice::where('invoice_id', $invoiceId)->first();

        if (!$invoice) {

            return response()->json([
                'success' => false,
                'message' => 'Invoice not found.'
            ]);
        }

        $services = ServiceCharge::where('invoice_id', $invoiceId)
            ->where('is_active', 1)
            ->get();

        $addonTotal = $services->sum('total_price');

        $pdf = Pdf::loadView(
            'amended_invoice',
            [
                'invoice' => $invoice,
                'services' => $services,
                'addonTotal' => $addonTotal,
                'amendedTotal' =>
                    $invoice->grand_total + $addonTotal,
                'generatedBy' =>
                    session('user_id')
            ]
        );

        $pdfFileName =
        storage_path(
            'app/temp_' .
            preg_replace(
                '/[^A-Za-z0-9]/',
                '',
                $invoiceId
            ) .
            '.pdf'
        );

        $pdf->save($pdfFileName);

        $recipientEmail = null;

        if ($invoice->billing_type === 'Company')
        {
            $recipientEmail =
                $invoice->company_email;
        }
        else
        {
            $recipientEmail =
                $invoice->email;
        }

        try {

    Mail::to($recipientEmail)
        ->send(
            new AmendedInvoiceMail(
                $invoice,
                $pdfFileName
            )
        );

        return response()->json([
            'success' => true,
            'message' => 'Invoice emailed successfully.'
        ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

        if(file_exists($pdfFileName))
        {
            unlink($pdfFileName);
        }

        return response()->json([
            'success' => true,
            'message' =>
                'Invoice emailed successfully to ' .
                $recipientEmail
        ]);
    }

    public function downloadPdf($invoiceId)
    {
        // code sama macam generatePdf()

        return $pdf->download(
            'Amended_Invoice_' .
            $invoiceId .
            '.pdf'
        );
    }
}