<?php

namespace App\Http\Controllers;

use App\Models\student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $student = Student::all();
        return view('student.index', [
            'student' => $student
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // DATA VALIDATE
        $request->validate([
            "name"      => "required",
            "email"     => "required|email",
            "phone"     => "required",
            "user_name" => "required|unique:students",
            "skill"     => "required",
            "photo"     => "required|mimes:png,jpg,jpeg|max:1024"
         ]);

        // photo name
            $photo = $request->file('photo');

        // Extension
            $extension = $photo->getClientOriginalExtension(); // png

        // New file name
             $photoName = md5(rand(100000,1000000) . '_' . time() . '_' . str_shuffle("asdfgjkllkjhewer")) 
             . '.' . $extension;

        // File Upload
             $photo->move(public_path('media'), $photoName);

        


         Student::create([
            'name'      => $request -> name,
            'email'     => $request -> email,
            'phone'     => $request -> phone,
            'user_name' => $request -> user_name,
            'skill'     => $request -> skill,
            'photo'     => $photoName
         ]);
             // return
    return back()->with('success', 'Student created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(student $student)
    {
        //
        $single_student = Student::find($student -> id);
         return view('student.show',[
            'singleStudent' => $single_student
         ] );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(student $student)
    {
        //
        $single_student = Student::find($student -> id);
         return view('student.edit', compact('single_student'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, student $student)
{
   

    $student = Student::findOrFail($student->id);

    // Validation
    $request->validate([
        "name"      => "required",
        "email"     => "required|email",
        "phone"     => "required",
        "user_name" => "required|unique:students,user_name," . $student->id,
        "skill"     => "required",
        "photo"     => "nullable|mimes:png,jpg,jpeg|max:1024"
    ]);

    // Field Update
    $student->name = $request->name;
    $student->email = $request->email;
    $student->phone = $request->phone;
    $student->user_name = $request->user_name;
    $student->skill = $request->skill;

    // New Image Setup
    if ($request->hasFile('photo')) {

        // Delete Old Image
        if ($student->photo && file_exists(public_path('media/' . $student->photo))) {
            unlink(public_path('media/' . $student->photo));
        }

        // New Image Process
        $photo = $request->file('photo');
        $extension = $photo->getClientOriginalExtension();
        $photoName = md5(rand(100000, 1000000) . '_' . time()) . '.' . $extension;

        $photo->move(public_path('media'), $photoName);

        $student->photo = $photoName;
    }

    $student->save();
    // return
    return back()->with('success', 'Student updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(student $student)
    {
        //
        Student::destroy($student -> id);
        return back();
    }
}
