<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Invoice;

class HistoryController extends Controller
{
    public function index()
    {
        // Kita tukar 'created_at' kepada 'invoice_id' supaya tiada error
        $personal = Invoice::whereRaw('LOWER(billing_type) = ?', ['personal'])
            ->orderBy('invoice_id', 'desc') 
            ->get();

        $company = Invoice::whereRaw('LOWER(billing_type) = ?', ['company'])
            ->orderBy('invoice_id', 'desc')
            ->get();

        return view('history', [
            'personal' => $personal,
            'company' => $company
        ]);
    }

    public function creditHistory()
    {
        $personal = Invoice::where('billing_type', 'Personal')->get();

        $company = Invoice::where('billing_type', 'Company')
            ->get();

        return view(
            'creedit_history',
            compact('personal', 'company')
        );
    }
}