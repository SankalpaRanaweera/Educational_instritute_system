<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        // Teacher::create($request->validate([
            $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:teachers',
            'subject' => 'required|string',
            'salary' => 'required|numeric',
            'class_fee' => 'required|numeric',
        ]);

        Teacher::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'subject' => $validated['subject'],
        'salary' => $validated['salary'],
    ]);


         ClassModel::updateOrCreate(
        ['name' => $validated['subject']],
         ['fee' => $validated['class_fee']]
    );

        return redirect()->route('teachers.index');
        
    }

    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, $id)
    {
        //$teacher = Teacher::findOrFail($id);
        // $teacher->update($request->validate([
        //     'name' => 'required|string',
        //     'email' => 'required|email|unique:teachers,email,'.$id,
        //     'subject' => 'required|string',
        //     'salary' => 'required|numeric',
        // ]));

        $validated = $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:teachers,email,' . $id,
        'subject' => 'required|string',
        'salary' => 'required|numeric',
        'class_fee' => 'required|numeric',
    ]);

     $teacher = Teacher::findOrFail($id);
    $teacher->update($validated);

    \App\Models\ClassModel::where('name', $validated['subject'])->update([
        'fee' => $validated['class_fee']
    ]);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully!');
    }


public function destroy($id)
{
    $teacher = Teacher::findOrFail($id);

    // Delete the class that was created by this teacher (based on subject)
    $class = ClassModel::where('name', $teacher->subject)->first();

    if ($class) {
        $class->forcedelete(); // This will also remove links from pivot table if set up properly
    }

    $teacher->delete();

    return redirect()->route('teachers.index')->with('success', 'Teacher and related class removed successfully');
}

}

