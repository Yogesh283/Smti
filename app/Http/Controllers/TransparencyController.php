<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class TransparencyController extends Controller
{
    public function index()
    {
        $donors = Payment::query()
            ->where('status', 'paid')
            ->where('show_on_donor_list', true)
            ->whereRaw("receipt_no REGEXP '^[0-9]+$'")
            ->orderByRaw('CAST(receipt_no AS UNSIGNED) asc')
            ->paginate(50);

        return view('website.transparency', ['donors' => $donors]);
    }
}
