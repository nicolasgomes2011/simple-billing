<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function create()
    {
        return view('bills.create', [
            'categories' => Category::orderBy('name')->get(),
            'vendors' => Vendor::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'due_date' => ['required', 'date'],
            'category_id' => ['required', 'exists:categories,id'],
            'vendor_id' => ['nullable', 'exists:vendors,id'],
            'recurrence' => ['nullable', 'in:single,monthly,yearly'],
            'status' => ['nullable', 'in:scheduled,paid,overdue,canceled'],
        ]);

        $data['recurrence'] = $data['recurrence'] ?? 'single';
        $data['status'] = $data['status'] ?? 'scheduled';

        Bill::create($data);

        return redirect()
            ->route('bills.create')
            ->with('success', 'Conta cadastrada com sucesso!');
    }
}
