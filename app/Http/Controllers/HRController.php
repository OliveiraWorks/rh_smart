<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TimeRecord;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class HRController extends Controller
{
    public function dashboard()
    {
        $totalEmployees = User::where('role', 'employee')->count();
        $todayRecords = TimeRecord::where('date', Carbon::today()->toDateString())->count();
        
        // Employees who clocked in today
        $presentToday = TimeRecord::where('date', Carbon::today()->toDateString())
            ->whereNotNull('clock_in')
            ->count();
        
        // Total hours worked today across all employees
        $totalHoursToday = TimeRecord::where('date', Carbon::today()->toDateString())
            ->whereNotNull('total_hours')
            ->sum('total_hours');
        
        // Recent records for quick view
        $recentRecords = TimeRecord::with('user')
            ->where('date', Carbon::today()->toDateString())
            ->orderBy('clock_in', 'desc')
            ->limit(5)
            ->get();
        
        return view('hr.dashboard', compact(
            'totalEmployees', 
            'todayRecords', 
            'presentToday', 
            'totalHoursToday',
            'recentRecords'
        ));
    }

    public function employees(Request $request)
    {
        $query = User::where('role', 'employee');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('cpf', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }
        
        $employees = $query->orderBy('name')->get();
        return view('hr.employees', compact('employees'));
    }

    public function createEmployee()
    {
        return view('hr.create_employee');
    }

    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'cpf' => 'required|string|max:14|unique:users',
            'address' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $validated['role'] = 'employee';

        User::create($validated);

        return redirect()->route('hr.employees')->with('success', 'Funcionário cadastrado com sucesso!');
    }

    public function records(Request $request)
    {
        $query = TimeRecord::with('user');
        
        // Filter by date
        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }
        
        // Filter by employee
        if ($request->filled('employee')) {
            $query->where('user_id', $request->employee);
        }
        
        $records = $query->orderBy('date', 'desc')->get();
        $employees = User::where('role', 'employee')->orderBy('name')->get();
        
        return view('hr.records', compact('records', 'employees'));
    }
}
