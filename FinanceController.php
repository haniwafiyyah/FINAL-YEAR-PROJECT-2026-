<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;


class FinanceController extends Controller
{
    
    public function store(Request $request)
    {
        // ==================================
        // VALIDATION
        // ==================================
        $data = $request->validate([
            'billing_type' => 'required|string',

            // PERSONAL
            'name' => 'nullable|required_if:billing_type,Personal|string|max:255',
            'email' => 'nullable|required_if:billing_type,Personal|email|max:255',

            'company_name' => 'nullable|required_if:billing_type,Company|string|max:255',
            'company_email' => 'nullable|required_if:billing_type,Company|email|max:255',
            'pic_name' => 'nullable|required_if:billing_type,Company|string|max:255',

            'room_category' => 'required|string',
            'room_number' => 'required|string|max:20',
            'nights' => 'required|numeric|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'payment_status' => 'required|string',
            'nationality' => 'required|string',
        ]);

        $billingType = strtolower($data['billing_type']);

        // ==================================
        // GENERATE INVOICE ID
        // ==================================
            do {
                $uniqueId = 'INV-' . rand(1000, 9999);
            } while (
                Invoice::where('invoice_id', $uniqueId)->exists()
            );

        // ==================================
        // CALCULATION
        // ==================================
        $subtotal =
            $data['nights']
            * $data['price_per_night'];

        $sst =
            $subtotal * 0.06;

        $tourismTax =
            $data['nationality']
            === 'Foreigner'
                ? ($data['nights'] * 10)
                : 0;

        $grandTotal =
            $subtotal
            + $sst
            + $tourismTax;

        try {

            // ==============================
            // SAVE TO DATABASE
            // ==============================
            $billingType = strtolower($data['billing_type']); // Tukar kepada lowercase siap-siap

            Invoice::create([
                'invoice_id' => $uniqueId,
                'billing_type' => $billingType,

                'guest_name' => ($billingType === 'personal') ? $data['name'] : null,
                'email' => ($billingType === 'personal') ? $data['email'] : null,

                'company_name' => ($billingType === 'company') ? $data['company_name'] : null,
                'company_email' => ($billingType === 'company') ? $data['company_email'] : null,
                'pic_name' => ($billingType === 'company') ? $data['pic_name'] : null,

                'room_category' => $data['room_category'],
                'room_number' => $data['room_number'],
                'nights' => $data['nights'],

                'subtotal' => $subtotal,
                'sst_amount' => $sst,
                'tourism_tax' => $tourismTax,
                'grand_total' => $grandTotal,

                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_status'],
                'nationality' => $data['nationality'],

                'invoice_date' => now(),
            ]);

            return response()->json([
                'message' =>
                    'Successfully created! Invoice ID : '
                    . $uniqueId,

                'invoice_id' =>
                    $uniqueId
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'error' =>
                    $e->getMessage()
            ], 500);
        }
    }

    public function paymentStatus()
    {
        $personal = Invoice::where('billing_type', 'personal')->get();

        $company = Invoice::where('billing_type', 'company')->get();

        $totalPaid = Invoice::where('payment_status', 'Paid')->sum('grand_total');

        $totalPending = Invoice::where('payment_status', 'Pending')->sum('grand_total');

        return view('paystat', compact(
            'personal',
            'company',
            'totalPaid',
            'totalPending'
        ));
    }

    public function markAsPaid($id)
    {
        // Gunakan find atau terus where pada model Invoice
        $updated = Invoice::where('invoice_id', $id)->update(['payment_status' => 'Paid']);

        if ($updated) {
            return response()->json(['message' => 'Status dikemaskini'], 200);
        }

        return response()->json(['message' => 'Gagal dikemaskini'], 400);
    }
}
