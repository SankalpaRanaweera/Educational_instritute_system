<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\Student;

class StudentController extends Controller
{
    public function create() {
        $classes = \App\Models\ClassModel::all();
        //$classes = ClassModel::whereHas('teacher')->get();

        return view('students.create', compact('classes'));
    }

    // public function store(Request $request) {
    //     $request->validate([
    //         'name' => 'required|string',
    //         'email' => 'required|email',
    //         'classroom_id' => 'required|exists:classes,id',
    //     ]);

    //     $class = ClassModel::find($request->classroom_id);

    //      if (!$class) {
    //     return back()->withErrors(['classroom_id' => 'Selected class not found.']);
    // }
    
    //     $requestData = $request->all();
    //     $requestData['fee'] = $class->fee;

    //     Student::create($requestData);

    //     return redirect()->route('students.index');
    // }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'class_ids' => 'required|array',
        'class_ids.*' => 'exists:classes,id',
    ]);

    // Calculate total fee from selected classes
    $totalFee = ClassModel::whereIn('id', $request->class_ids)->sum('fee');

    // Create the student without classroom_id
    $student = Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'fee' => $totalFee, // optional: store total fee
    ]);

    // Attach selected classes
    $student->classes()->attach($request->class_ids);

    return redirect()->route('students.index');
}

    public function index()
{
    $students = \App\Models\Student::with('classModel')->get();
    return view('students.index', compact('students'));
}

public function edit($id)
{
    $student = Student::findOrFail($id);
    $classes = ClassModel::all();
    return view('students.edit', compact('student', 'classes'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:students,email,' . $id,
        'class_ids' => 'required|array',
        'class_ids.*' => 'exists:classes,id',
    ]);
    $student = Student::findOrFail($id);
    //$class = ClassModel::find($request->classroom_id);
    // if (!$class) {
    //     return back()->withErrors(['classroom_id' => 'Selected class not found.']);
    // }
    $totalFee = \App\Models\ClassModel::whereIn('id', $request->class_ids)->sum('fee');

    
    $student->update([
        // 'name' => $request->name,
        // 'email' => $request->email,
        // 'classroom_id' => $class->id,
        // 'fee' => $class->fee,
        'name' => $request->name,
        'email' => $request->email,
        'fee' => $totalFee
    ]);
     $student->classes()->sync($request->class_ids);

    return redirect()->route('students.index')->with('success', 'Student updated successfully!');
}

public function destroy($id)
{
    $student = \App\Models\Student::findOrFail($id);

    // Detach related classes (if you're using many-to-many)
    $student->classes()->detach();

    $student->delete();

    return redirect()->route('students.index')->with('success', 'Student deleted successfully');
}


}

