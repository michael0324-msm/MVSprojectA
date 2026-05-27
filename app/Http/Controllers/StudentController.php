<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Degree;
use App\Models\Student;
use App\Models\UserAccounts;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['degree', 'userAccount'])
            ->orderBy('lname')
            ->orderBy('fname')
            ->paginate(10);

        return view('student.index', compact('students'));
    }

    public function create()
    {
        $degrees = Degree::orderBy('degree_title')->get();

        return view('student.add_student', compact('degrees'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => 'required|min:2',
            'lname' => 'required|min:2',
            'mname' => 'nullable|min:2',
            'contactno' => 'required|digits:11',
            'degree_id' => 'required|exists:degrees,id',
            'user_account_id' => 'nullable|exists:user_accounts,id',
            'email' => 'required|email|unique:user_accounts,email',
            'username' => 'required|unique:user_accounts,username',
            'password' => 'required|min:8',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = UserAccounts::create([
            'email' => $request->input('email'),
            'username' => $request->input('username'),
            'password' => Hash::make($request->input('password')),
            'role' => 'student',
            'must_change_password' => true,
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($request->file('photo'))->cover(300, 300);

            $filename = time() . '_' . uniqid() . '.jpg';
            $uploadPath = public_path('images');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $image->save($uploadPath . '/' . $filename);
            $photoPath = 'images/' . $filename;
        }

        $student = Student::create([
            'fname' => $request->input('fname'),
            'lname' => $request->input('lname'),
            'mname' => $request->input('mname'),
            'contactno' => $request->input('contactno'),
            'degree_id' => $request->input('degree_id'),
            'user_account_id' => $user->id,
            'photo' => $photoPath,
        ]);

        
        $msg = "New student added!";
        Log::info($msg);

        return response()->json([
            'success' => true,
            'message' => 'Successfully saved!',
            'student' => $student,
            'redirect' => route('student.index'),
        ]);
    }

    public function show(string $id)
    {
        $student = Student::with(['degree', 'userAccount'])->findOrFail($id);

        if (!request()->ajax()) {
            return view('student.showStudentDetails', compact('student'));
        }

        return response()->json([
            'success' => true,
            'title' => trim($student->fname . ' ' . $student->lname),
            'html' => view('student.partials.show_student_details', compact('student'))->render(),
        ]);
    }

    public function edit(string $id)
    {
        $student = Student::with('userAccount')->findOrFail($id);
        $degrees = Degree::orderBy('degree_title')->get();

        return view('student.edit_student', compact('student', 'degrees'));
    }

    public function update(Request $request, string $id)
    {
        $student = Student::with('userAccount')->findOrFail($id);
        $userAccount = $student->userAccount;

        $validator = Validator::make($request->all(), [
            'fname' => 'required|string|max:255',
            'mname' => 'nullable|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:user_accounts,email,' . optional($userAccount)->id,
            'contactno' => 'required|string|max:255',
            'degree_id' => 'nullable|exists:degrees,id',
            'user_account_id' => 'nullable|exists:user_accounts,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $student->fname = $request->input('fname');
        $student->mname = $request->input('mname');
        $student->lname = $request->input('lname');
        $student->contactno = $request->input('contactno');
        $student->degree_id = $request->input('degree_id');
        $student->save();


        if ($userAccount) {
            $userAccount->email = $request->input('email');
            $userAccount->save();
        }

        $msg = "Student updated!";
        Log::info($msg);

        return response()->json([
            'success' => true,
            'message' => 'Student account updated successfully.',
            'redirect' => route('student.index'),
        ]);
    }

    public function destroy(Request $request, string $id)
    {
        Student::destroy($id);

        $msg = "Student deleted!";
        Log::info($msg);
        Log::notice($msg);
        Log::warning($msg);
        Log::error($msg);
        Log::emergency($msg);
        Log::alert($msg);
        Log::critical($msg);

        return response()->json([
            'success' => true,
            'message' => 'Successfully deleted!',
        ]);
    }
}
