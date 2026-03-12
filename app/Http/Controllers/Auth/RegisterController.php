<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

// Adjust the import below to where your Employee model lives.
// If your model is in app/Employee.php use: use App\Employee;
// If it's in app/Models/Employee.php use: use App\Models\Employee;
use App\Employee as Employee;

class RegisterController extends Controller
{
    protected $redirectTo = '/user';

    public function __construct()
    {
        // only allow authenticated managers to access the register form & action
        $this->middleware('auth');
        $this->middleware('role:manager');
    }

    /**
     * Show registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Custom registration handler — creates the user but DOES NOT log them in.
     */
    public function register(Request $request)
    {
        // validate (will throw ValidationException if invalid)
        $this->validator($request->all())->validate();

        // create the user (attaches employee_id)
        $user = $this->create($request->all());

        return redirect($this->redirectTo)
               ->with('success', 'User created successfully.');
    }

    /**
     * Validation rules — require email to exist in employees.email AND be unique among users
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
           'name' => ['required', 'string', 'max:255'],
           // require that the email exists in employees.email AND is not already used in users table
           'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'exists:employees,email',    // <-- only allow employee emails
                'unique:users,email'         // <-- ensure not already registered as user
           ],
           // password must be at least 12 chars + 1 uppercase + 1 number + 1 special char
           'password' => [
               'required',
               'string',
               'min:12',
               'confirmed',
               'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).+$/'
           ],
           'role' => ['required', 'string', 'in:manager,sales_associate,inventory_staff'],
        ], [
           'password.regex' => 'Password must contain at least one uppercase letter, one number and one special character.',
           'password.min' => 'Password must be at least 12 characters.',
           'email.exists' => 'That email is not in our employee records. Only employees can be registered.',
        ]);
    }

    /**
     * Create the user and link employee_id (if employee row exists)
     */
    protected function create(array $data)
    {
        // find employee by email (safe because validator ensures it exists)
        $employee = Employee::where('email', $data['email'])->first();

        return User::create([
           'name' => $data['name'],
           'email' => $data['email'],
           'password' => Hash::make($data['password']),
           'role' => $data['role'] ?? 'sales_associate',
           // requires users.employee_id column (nullable)
           'employee_id' => $employee ? $employee->id : null,
        ]);
    }

    /**
     * Optional JSON endpoint for client-side quick-check (still enforce server-side)
     * Route example: Route::post('check-employee-email','Auth\RegisterController@checkEmployeeEmail')->middleware(['auth','role:manager']);
     */
    /**
 * AJAX: Check if an email belongs to an employee and whether it's already registered.
 */
public function checkEmployeeEmail(Request $request)
{
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    // Find employee (select only needed columns)
    $employee = \App\Employee::select('id', 'first_name', 'last_name', 'email')
                              ->where('email', $request->email)
                              ->first();

    $alreadyRegistered = (bool) \App\User::where('email', $request->email)->exists();

    return response()->json([
        'is_employee' => (bool) $employee,
        'already_registered' => $alreadyRegistered,
        'employee' => $employee ? [
            'id' => $employee->id,
            'full_name' => trim($employee->first_name . ' ' . $employee->last_name),
            'email' => $employee->email,
        ] : null,
    ]);
}

}
