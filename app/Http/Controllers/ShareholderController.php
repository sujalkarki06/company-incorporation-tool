<?php

namespace App\Http\Controllers;
use App\Models\Shareholder;
use App\Models\Company;

use Illuminate\Http\Request;

class ShareholderController extends Controller
{
    public function store(Request $request)
{
    if (!session()->has('company_id')) {
        return redirect()->route('company.create');
    }

    $company = Company::with('shareholders')
                ->find(session('company_id'));

    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'nationality' => 'required|string|max:255',
    ]);

    Shareholder::create([
        'company_id' => $company->id,
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'nationality' => $request->nationality,
    ]);

   $currentCount = $company->shareholders()->count();

    if ($currentCount < $company->shareholder_number) {
        return redirect()->route('shareholder.create')
            ->with('success', 'Shareholder added. Add next one.');
    }

    session()->forget('company_id'); 

    return redirect()->route('success');
}

    public function create()
{
    if (!session()->has('company_id')) {
        return redirect()->route('company.create');
    }

    $company = Company::with('shareholders')
                ->find(session('company_id'));

    return view('page.shareholder_form', compact('company'));
}
}
