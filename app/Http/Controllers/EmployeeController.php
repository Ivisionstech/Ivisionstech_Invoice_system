<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateEmployeeRequest;
use App\Models\Employee;
use App\Repositories\ClientRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
     private $clientRepository;

    public function __construct(ClientRepository $clientRepo)
    {
        $this->clientRepository = $clientRepo;
    }
    public function index()
    {
        try{
            return view('employee.index');
        }catch(\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function show($uuid, Request $request)
    {
        try{
            $employee = Employee::where('uuid', $uuid)->firstOrFail();
        $activeTab = $request->get('Active', 'overview');

            return view('employee.show', compact('employee', 'activeTab'));
        }catch(\Exception $e){
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function create()
    {
        try{
            $countries = $this->clientRepository->getData();
            return view('employee.create', compact('countries'));
        }catch(\Exception $e){
            Log::info($e->getMessage());
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }
    public function edit($uuid)
{
    try {
        $employee = Employee::where('uuid', $uuid)->firstOrFail();
        $countries = $this->clientRepository->getData();

        return view('employee.edit', compact('employee', 'countries'));

    } catch (\Exception $e) {
        return redirect()->route('employees.index')
            ->withErrors(['error' => $e->getMessage()]);
    }
}

    public function store(CreateEmployeeRequest $request)
    {
        try{
            // dd($request->all());
            DB::beginTransaction();
            $path = null;

            if($request->hasFile('profile')) {
            $file = $request->file('profile');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $path = $file->storeAs('uploads/employees', $filename);
            }
            Employee::create([
                'uuid' => Str::uuid(),
                'title' => $request->title,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'dob' => $request->dob,
                'nationality' => $request->nationality,
                'designation' => $request->designation,
                'national_insurance_number' => $request->national_insurance_number,
                'mobile' => $request->mobile,
                'day_time_phone' => $request->day_time_phone,
                'home_telephone' => $request->home_telephone,
                'marital_status' => $request->marital_status,
                'first_address' => $request->first_address,
                'second_address' => $request->second_address,
                'third_address' => $request->third_address,
                'town' => $request->town,
                'country' => $request->country,
                'postcode' => $request->postcode,
                'profile' => $path,
                'salary' => $request->salary,
                'salary_type' => $request->salary_type,
                'date_of_join' => $request->date_of_join,
                'password' => Hash::make($request->password),
                'note' => $request->notes,
            ]);
            DB::commit();
            return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
        }catch(\Exception $e){
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function delete($uuid)
    {
        try{
            DB::beginTransaction();
            $employee = Employee::where('uuid', $uuid)->firstOrFail();
            $employee->update([
                'deleted' => 1
            ]);
            $employee->delete();
            DB::commit();
            return response()->json(['success' => 'Employee deleted successfully.']);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function update(CreateEmployeeRequest $request, $uuid)
{
    $employee = Employee::where('uuid', $uuid)->firstOrFail();


    if ($request->filled('password')) {
         $password= bcrypt($request->password);
    } else {
$password = $employee->password;
    }
$path = $employee->profile;
    if ($request->hasFile('profile')) {
        $path = $request->file('profile')->store('employees', 'public');
    }

    $employee->update([
          'title' => $request->title,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'dob' => $request->dob,
                'nationality' => $request->nationality,
                'designation' => $request->designation,
                'national_insurance_number' => $request->national_insurance_number,
                'mobile' => $request->mobile,
                'day_time_phone' => $request->day_time_phone,
                'home_telephone' => $request->home_telephone,
                'marital_status' => $request->marital_status,
                'first_address' => $request->first_address,
                'second_address' => $request->second_address,
                'third_address' => $request->third_address,
                'town' => $request->town,
                'country' => $request->country,
                'postcode' => $request->postcode,
                'profile' => $path,
                'salary' => $request->salary,
                'salary_type' => $request->salary_type,
                'date_of_join' => $request->date_of_join,
                'password' => Hash::make($request->password),
                'note' => $request->notes,
    ]);

    return redirect()->route('employees.index')
        ->with('success', 'Employee updated successfully.');
}


}
