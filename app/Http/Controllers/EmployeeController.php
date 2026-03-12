<?php

namespace App\Http\Controllers;

use App\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:manager');
    }
    /**
     * Show list view.
     */
    public function index()
    {
        return view('employees.index');
    }

    /**
     * API endpoint for DataTables.
     */
    public function apiEmployees()
{
    // Make sure the import is correct for your model: use App\Employee;
    $employees = Employee::select(
        'id',
        'first_name',
        'last_name',
        'email',
        'position',
        'phone',
        'hired_at',
    )->whereNull('deleted_at')->orderBy('first_name')->get();

    $data = $employees->map(function ($e) {
        return [
            'id'        => $e->id,
            'full_name' => trim($e->first_name . ' ' . $e->last_name),
            'email'     => $e->email,
            'position'  => $e->position,
            'phone'     => $e->phone,
            'hired_at'  => optional($e->hired_at)->toDateString(),
        ];
    });

    return response()->json(['data' => $data]);
}

    /**
     * Create form.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store employee.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'  => ['required','string','max:255'],
            'last_name'   => ['required','string','max:255'],
            'email'       => ['nullable','email','max:255', Rule::unique('employees','email')],
            'position'    => ['nullable','string','max:255'],
            'phone'       => ['nullable','string','max:50'],
            'address'     => ['nullable','string'],
            'hired_at'    => ['nullable','date']
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }
}
