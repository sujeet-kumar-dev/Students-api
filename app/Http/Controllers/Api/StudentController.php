<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Subject;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = Student::query();

    // 🔎 Multi-field Search
    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('Roll_no', 'like', '%' . $request->search . '%');
        });
    }

    // 🎯 Class Filter
    if ($request->class) {
        $query->where('class', $request->class);
    }

    // 📊 Sorting
    if ($request->sort == 'latest') {
        $query->latest(); // created_at desc
    } elseif ($request->sort == 'oldest') {
        $query->oldest(); // created_at asc
    }

    // 📄 Pagination
    $students = $query->paginate(5);

    return response()->json([
        'status' => true,
        'data' => $students
    ]);
}

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string',
        'class' => 'required|string',
        'Roll_no' => 'required|unique:students,Roll_no',
        'description' => 'nullable|string'
    ]);

    $student = Student::create($validated);

    return response()->json([
        'status' => true,
        'message' => 'Student Created Successfully',
        'data' => $student
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       $student = Student::find($id);

        if (!$student) {
            return response()->json(['message' => 'Not Found'], 404);
        }

        return response()->json($student);
    }

    /**
     * Update the specified resource in storage.
     */
        public function update(Request $request, string $id)
        {
            $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Student Not Found'
            ], 404);
        }

    
        $validated = $request->validate([
            'name' => 'required|string',
            'class' => 'required|string',
            'Roll_no' => 'required|unique:students,Roll_no,' . $id,
            'description' => 'nullable|string'
        ]);

    
        $student->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Student Updated Successfully',
            'data' => $student
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $student = Student::find($id);

    if (!$student) {
        return response()->json([
            'status' => false,
            'message' => 'Student Not Found'
        ], 404);
    }

    $student->delete();

    return response()->json([
        'status' => true,
        'message' => 'Student Deleted Successfully'
    ], 200);
}

public function addSubject(Request $request, $id)
{
    
    $student = Student::findOrFail($id);

    $validated = $request->validate([
        'subject_name' => 'required|string',
        'marks' => 'nullable|integer'
    ]);

    $subject = $student->subjects()->create($validated);

    return response()->json([
        'status' => true,
        'message' => 'Subject Added Successfully',
        'data' => $subject
    ], 201);
}


}
