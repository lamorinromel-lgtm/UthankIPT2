<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class DailyCollectionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $payments = Payment::with([
            'paidPaymentSchedules.paymentSchedule.loan.debtor'
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('payor', 'like', "%{$search}%")
                        ->orWhereHas('paidPaymentSchedules.paymentSchedule.loan.debtor', function ($query) use ($search) {
                            $query->where('fname', 'like', "%{$search}%")
                                ->orWhere('lname', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('paid_at', 'asc')
            ->paginate(20)
            ->withQueryString();

        return view('daily-collection.index', compact('payments', 'search'));
    }
}
