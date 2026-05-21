<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\Student;
// use App\Models\Teacher;


// class DashboardController extends Controller
// {
//     public function index()
// {
//     $electricity = 10000; // You can load this from a database table if needed
//     $water = 5000;
//     $teacher_salaries = Teacher::sum('salary');

//     $monthly_income = Student::join('classes', 'students.class_id', '=', 'classes.id')
//         ->sum('classes.fee');

//     $monthly_expense = $electricity + $water + $teacher_salaries;
//     $monthly_profit = $monthly_income - $monthly_expense;

//     return view('dashboard.index', compact('monthly_income', 'monthly_expense', 'monthly_profit'));
// }

// }


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Expense;
use App\Models\Teacher;

class DashboardController extends Controller
{
   public function index()
{
    
    $expenses = \App\Models\Expense::latest()->first();

    
    $income = \App\Models\Student::with('classes')->get()->sum(function ($student) {
         return $student->classes->sum('fee');
    });


    $teacherSalaries = \App\Models\Teacher::sum('salary');

    
    $water = $expenses->water_bill ?? 0;
    $electricity = $expenses->electricity_bill ?? 0;
    $other = $expenses->other_bill ?? 0;

    $bills = $water + $electricity + $other;

    $totalExpenses = $teacherSalaries + $bills;

    
    $profit = $income - $totalExpenses;

    return view('dashboard.index', [
        'income' => $income,
        'teacherSalaries' => $teacherSalaries,
        'totalExpenses' => $totalExpenses,
        'profit' => $profit,
        'expenses' => $expenses,
    ]);
}


    public function createExpenseForm()
    {
        return view('dashboard.create_expense');
    }

    public function storeExpense(Request $request)
    {
        $request->validate([
            'water_bill' => 'required|numeric',
            'electricity_bill' => 'required|numeric',
            'other_bill' => 'required|numeric',
            'month' => 'required|date',
        ]);

        Expense::create($request->all());
        return redirect()->route('dashboard.index');
    }
}
