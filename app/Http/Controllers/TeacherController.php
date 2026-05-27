<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\UserAccounts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::with('userAccount')->orderBy('lname')->orderBy('fname')->paginate(10);

        return view('teacher.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teacher.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => ['required', 'string', 'max:255'],
            'mname' => ['nullable', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'contactno' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('user_accounts', 'username')],
            'email' => ['required', 'email', 'max:255', Rule::unique('user_accounts', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $userAccount = UserAccounts::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'teacher',
            'is_active' => 1,
            'must_change_password' => true,
        ]);

        Teacher::create([
            'fname' => $validated['fname'],
            'mname' => $validated['mname'] ?? null,
            'lname' => $validated['lname'],
            'contactno' => $validated['contactno'],
            'user_account_id' => $userAccount->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Teacher account created successfully.',
            'redirect' => route('teacher.index'),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $teacher = Teacher::with('userAccount')->findOrFail($id);

        return view('teacher.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $teacher = Teacher::with('userAccount')->findOrFail($id);

        return view('teacher.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $teacher = Teacher::with('userAccount')->findOrFail($id);
        $userAccount = $teacher->userAccount;

        $validator = Validator::make($request->all(), [
            'fname' => ['required', 'string', 'max:255'],
            'mname' => ['nullable', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'contactno' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('user_accounts', 'username')->ignore($userAccount->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('user_accounts', 'email')->ignore($userAccount->id)],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $teacher->fname = $validated['fname'];
        $teacher->mname = $validated['mname'] ?? null;
        $teacher->lname = $validated['lname'];
        $teacher->contactno = $validated['contactno'];
        $teacher->save();

        $userAccount->username = $validated['username'];
        $userAccount->email = $validated['email'];
        $userAccount->save();

        return response()->json([
            'success' => true,
            'message' => 'Teacher account updated successfully.',
            'redirect' => route('teacher.index'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $teacher = Teacher::with('userAccount')->findOrFail($id);
        $userAccount = $teacher->userAccount;

        if ($userAccount) {
            $userAccount->delete();
        } else {
            $teacher->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Teacher account deleted successfully.',
        ]);
    }
}
