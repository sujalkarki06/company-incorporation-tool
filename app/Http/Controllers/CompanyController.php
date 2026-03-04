<?php

namespace App\Http\Controllers;
use App\Models\Company;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function create()
    {
        return view('page.company_form'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|unique:companies,company_name',
            'shareholder_number' => 'required|integer|min:1|max:10',
            'total_capital' => 'required|numeric|min:50000',
            ], [
            'company_name.unique' => 'This company name is already registered. Please choose another name.',
        ]);

         // Checking for existing incomplete company with same details
        $existingDraft = Company::where('company_name', $request->company_name)
            ->whereDoesntHave('shareholders') 
            ->latest()
            ->first();

        if ($existingDraft) {
            // Updating existing draft
            $existingDraft->update([
                'shareholder_number' => $request->shareholder_number,
                'total_capital' => $request->total_capital,
                'updated_at' => now()
            ]);
            
            $company = $existingDraft;

         session()->flash('info', 'Updated existing company draft.');
        } else {

        $company = Company::create([
                'company_name' => $request->company_name,
                'shareholder_number' => $request->shareholder_number,
                'total_capital' => $request->total_capital,
                'status' => 'draft' // Add status field to companies table
            ]);
        }

        session([
            'company_id' => $company->id,
            'step1_completed' => true,
            'shareholder_count' => $company->shareholder_number
        ]);

        
        return redirect()->route('shareholder.create')
            ->with('success', 'Company information saved. Please add shareholder details.');
    }

     public function index(Request $request)
{
    if ($request->query('key') !== 'mysecret') {
        abort(403, 'Unauthorized');
    }

    $companies = Company::all();
    return view('admin.dashboard', compact('companies'));
}

    public function show(Company $company)
    {
        $company->load('shareholders');
        return view('admin.company_detail', compact('company'));
    }
}
