<?php

namespace App\Http\Controllers;

use App\Exports\ExportSuppliers;
use App\Imports\SuppliersImport;
use App\Traits\LogsActivity;
use App\User;
use Excel;
use Illuminate\Http\Request;
use PDF;
use Yajra\DataTables\DataTables;

class UserController extends Controller {
	use LogsActivity;
	public function __construct() {
    $this->middleware('role:manager')->except(['apiUsers']);
}

	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index() {
    return view('user.index');
}


	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create() {
		//
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
{
    $this->validate($request, [
        'name'  => 'required|string|min:2',
        'email' => 'required|email|unique:users,email',
        'role'  => 'required|string|in:manager,sales_associate,inventory_staff',
        'date_joined' => 'nullable|date',
        'password' => 'required|string|min:12|regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).+$/',
    ], [
        'password.regex' => 'Password must contain at least one uppercase letter, one number, and one special character.',
        'password.min' => 'Password must be at least 12 characters.',
    ]);

    // 🔥 FIND EMPLOYEE BY EMAIL
    $employee = Employee::where('email', $request->email)->first();

    if (!$employee) {
        return response()->json([
            'success' => false,
            'message' => 'This email is not registered as an employee.',
        ], 422);
    }

    // 🔥 CREATE USER AND LINK EMPLOYEE
    $user = User::create([
        'employee_id' => $employee->id,
        'name'        => $request->name,
        'email'       => $request->email,
        'role'        => $request->role,
        'password'    => bcrypt($request->password),
        'date_joined' => $request->date_joined ?? now()->toDateString(),
    ]);

    $this->logActivity('created', 'User', $user->id, 'Created user: ' . $user->name . ' (' . $user->email . ')');

    return response()->json([
        'success' => true,
        'message' => 'User created and linked to employee',
    ]);
}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show($id) {
		//
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id) {
		$users = User::find($id);
		return $users;
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, $id) {
		$this->validate($request, [
			'name' => 'required|string|min:2',
			'email' => 'required|string|email|max:255|unique:users,email,'.$id,

		]);

		$users = User::findOrFail($id);
		$oldValues = $users->toArray();

		$users->update($request->only(['name', 'email']));

		$this->logActivity('updated', 'User', $users->id, 'Updated user: ' . $users->name, $oldValues, $users->fresh()->toArray());

		return response()->json([
			'success' => true,
			'message' => 'users Updated',
		]);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id) {
		$user = User::findOrFail($id);
		$this->logActivity('deleted', 'User', $user->id, 'Deleted user: ' . $user->name . ' (' . $user->email . ')');
		$user->delete();

		return response()->json([
			'success' => true,
			'message' => 'User Delete',
		]);
	}

	public function apiUsers() {
    return DataTables::of(
        User::select('id', 'name', 'email', 'role', 'date_joined')
    )
    ->editColumn('date_joined', function($user) {
        // If date_joined is null, show current date
        return $user->date_joined ? \Carbon\Carbon::parse($user->date_joined)->format('M d, Y') : \Carbon\Carbon::now()->format('M d, Y');
    })
    ->editColumn('role', function($user) {
        // Format role nicely (capitalize, replace underscores)
        return ucwords(str_replace('_', ' ', $user->role));
    })
    ->make(true);
}



	public function ImportExcel(Request $request) {
		//Validasi
		$this->validate($request, [
			'file' => 'required|mimes:xls,xlsx',
		]);

		if ($request->hasFile('file')) {
			//UPLOAD FILE
			$file = $request->file('file'); //GET FILE
			Excel::import(new SuppliersImport, $file); //IMPORT FILE
			return redirect()->back()->with(['success' => 'Upload file data suppliers !']);
		}

		return redirect()->back()->with(['error' => 'Please choose file before!']);
	}

	public function exportSuppliersAll() {
		$suppliers = Supplier::all();
		$pdf = PDF::loadView('suppliers.SuppliersAllPDF', compact('suppliers'));
		return $pdf->download('suppliers.pdf');
	}

	public function exportExcel() {
		return (new ExportSuppliers)->download('suppliers.xlsx');
	}
}
