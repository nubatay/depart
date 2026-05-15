<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $students = Student::all();
        $edit = null;

        if($request->has('edit_id')){
            $edit = Student::findOrFail($request->edit_id);
        }

        return view('dashboard', compact('students', 'edit'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Student::create($request->all());
        return back()->with('success', 'student created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        Student::findOrFail($id)->update($request->all());
        return back()->with('success', 'student updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return back()->with('success', 'student deleted');
    }

    public function export()
    {
        $data = Student::all();
        $csv = "ID,Name,Subject,Grade,Remarks\n";

        foreach($data as $s){
            $csv .= "{$s->id},{$s->name},{$s->subject},{$s->grade},{$s->remarks}\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="students.csv"');
    }
}
