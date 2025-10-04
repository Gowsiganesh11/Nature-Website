<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Http\Requests\CompanyRequest;
use App\Models\Employee;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web'); // only admin (web) can manage companies; change if needed
    }

    public function index(Request $request)
    {
        $companies = Company::latest()->paginate(10);
        if ($request->ajax()) {
            return view('companies.table', compact('companies'))->render();
        }
        return view('companies.index', compact('companies'));
    }

public function store(CompanyRequest $request)
{
    $data = $request->only(['name', 'email', 'website']);
    $data['password'] = Hash::make($request->password);

    if ($request->hasFile('logo')) {
        $path = $request->file('logo')->store('logos', 'public');
        $data['logo'] = $path;
    }

    $company = Company::create($data);

    if ($request->ajax()) {
        $companies = Company::latest()->paginate(10);
        return view('companies.table', compact('companies'))->render();
    }

    return redirect()->route('companies.index')->with('success', 'Company created successfully.');
}



    public function show(Company $company)
    {
        return view('companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(CompanyRequest $request, Company $company)
    {
        $data = $request->only(['name', 'email', 'website']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('logo')) {
            // remove old
            if ($company->logo && Storage::disk('public')->exists($company->logo)) {
                Storage::disk('public')->delete($company->logo);
            }
            $path = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $path;
        }

        $company->update($data);

        return redirect()->route('companies.index')->with('success', 'Company updated.');
    }

    public function destroy(Company $company)
    {
        if ($company->logo && Storage::disk('public')->exists($company->logo)) {
            Storage::disk('public')->delete($company->logo);
        }
        $company->delete();

        return back()->with('success', 'Company deleted.');
    }


}