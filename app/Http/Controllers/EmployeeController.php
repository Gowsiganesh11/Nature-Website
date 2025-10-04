<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use App\Http\Requests\EmployeeRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web'); // only admin can manage employees (change as needed)
    }

    public function index(Request $request)
    {
        $employees = Employee::with('company')->latest()->paginate(10);
        if ($request->ajax()) {
            return view('employees.table', compact('employees'))->render();
        }
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $companies = Company::all();
        return view('employees.create', compact('companies'));
    }

    public function store(EmployeeRequest $request)
    {
        $data = $request->only(['first_name','last_name','company_id','email','phone']);
        $data['password'] = Hash::make($request->password);

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $data['resume'] = $path;
        }

        $employee = Employee::create($data);

        if ($request->ajax()) {
            $employees = Employee::with('company')->latest()->paginate(10);
            return view('employees.table', compact('employees'))->render();
        }

        return redirect()->route('employees.index')->with('success','Employee created.');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $companies = Company::all();
        return view('employees.edit', compact('employee','companies'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $data = $request->only(['first_name','last_name','company_id','email','phone']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('resume')) {
            // delete old
            if ($employee->resume && Storage::disk('public')->exists($employee->resume)) {
                Storage::disk('public')->delete($employee->resume);
            }
            $path = $request->file('resume')->store('resumes', 'public');
            $data['resume'] = $path;
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success','Employee updated.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->resume && Storage::disk('public')->exists($employee->resume)) {
            Storage::disk('public')->delete($employee->resume);
        }
        $employee->delete();

        return back()->with('success','Employee deleted.');
    }
}
