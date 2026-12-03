<?php
namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->type;

        $loans = Loan::with('debtor')
            ->withSum('paymentSchedules', 'balance')
            ->when($type, function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('loans.index', compact('loans', 'type'));
    }

    public function show($id)
    {
        $loan = Loan::with(['debtor', 'paymentSchedules'])
            ->findOrFail($id);

        return view('loans.show', compact('loan'));
    }
}
