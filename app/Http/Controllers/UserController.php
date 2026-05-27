<?php

namespace App\Http\Controllers;

use App\Models\Degree;
use Illuminate\Http\Request;
use App\Models\UserAccounts;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $account = UserAccounts::with(['students.degree', 'teachers'])->findOrFail($id);

        if (request()->ajax()) {
            $studentProfile = $account->students->first();
            $fullName = $studentProfile
                ? trim($studentProfile->fname . ' ' . ($studentProfile->mname ? $studentProfile->mname . ' ' : '') . $studentProfile->lname)
                : $account->username;

            return response()->json([
                'success' => true,
                'title' => $fullName,
                'html' => view('accounts.partials.show_account_details', compact('account'))->render(),
            ]);
        }

        return view('accounts.show', compact('account'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $account = UserAccounts::with(['students', 'teachers'])->findOrFail($id);
        $degrees = Degree::orderBy('degree_title')->get();

        return view('accounts.edit', compact('account', 'degrees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $account = UserAccounts::with('students')->findOrFail($id);
        $studentProfile = $account->students->first();

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('user_accounts', 'username')->ignore($account->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('user_accounts', 'email')->ignore($account->id)],
            'role' => ['required', Rule::in(['admin', 'teacher', 'student'])],
            'is_active' => ['required', Rule::in(['0', '1'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'fname' => [$studentProfile ? 'required' : 'nullable', 'string', 'max:255'],
            'mname' => ['nullable', 'string', 'max:255'],
            'lname' => [$studentProfile ? 'required' : 'nullable', 'string', 'max:255'],
            'contactno' => [$studentProfile ? 'required' : 'nullable', 'string', 'max:255'],
            'degree_id' => [$studentProfile ? 'required' : 'nullable', 'exists:degrees,id'],
        ]);

        $account->username = $validated['username'];
        $account->email = $validated['email'];
        $account->role = $validated['role'];
        $account->is_active = (int) $validated['is_active'];

        if (!empty($validated['password'])) {
            $account->password = Hash::make($validated['password']);
            $account->must_change_password = true;
        }

        $account->save();

        if ($studentProfile) {
            $studentProfile->fname = $validated['fname'];
            $studentProfile->mname = $validated['mname'] ?? null;
            $studentProfile->lname = $validated['lname'];
            $studentProfile->contactno = $validated['contactno'];
            $studentProfile->degree_id = $validated['degree_id'];
            $studentProfile->save();
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Account updated successfully.',
            ]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Account updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $account = UserAccounts::with('students')->findOrFail($id);

        foreach ($account->students as $student) {
            $student->delete();
        }


        $account->delete();

        return response()->json([
            'success' => true,
            'message' => 'Account deleted successfully.',
        ]);

        // return redirect()->route('admin.dashboard')->with('success', 'Account deleted successfully.');
    }

    public function login(Request $request){
        if (Session::has('logged_id') && Session::has('logged_role')) {
            return $this->redirectToDashboard(Session::get('logged_role'));
        }

        return view('loginPage');
    }

    public function authenticate(Request $request)
    {
        if (Session::has('logged_id') && Session::has('logged_role')) {
            return $this->redirectToDashboard(Session::get('logged_role'));
        }

        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user_name = $credentials['username'];
        $pass_word = $credentials['password'];

        $user = UserAccounts::where('username', '=', $user_name, 'and')->first();
        if($user && Hash::check($pass_word, $user->password)){
            $request->session()->regenerate();
            Session::put('logged_id', $user->id);
            Session::put('logged_user', $user->username);
            Session::put('logged_role', $user->role);
            if ($user->role === 'student' && $user->must_change_password) {
                Session::put('pending_password_change_user_id', $user->id);

                return redirect()->route('password.change.form');
            }

            return $this->redirectToDashboard($user->role);
        } else{
            $message = "Wrong credentials. Please try again.";
            return back()->withInput($request->only('username'))->with("message", $message);
        }
    }

    public function showChangePasswordForm(Request $request)
    {
        $pendingUserId = Session::get('pending_password_change_user_id');

        if (!$pendingUserId) {
            return redirect()->route('login')->with('message', 'Please log in to continue.');
        }

        return view('changePassword')->with('userId', $pendingUserId);
    }

    public function updatePassword(Request $request)
    {
        $pendingUserId = Session::get('pending_password_change_user_id');

        if (!$pendingUserId) {
            return redirect()->route('login')->with('message', 'Please log in to continue.');
        }

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|different:current_password|confirmed',
        ]);

        $user = UserAccounts::findOrFail($pendingUserId);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ])->withInput();
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
            'must_change_password' => false,
        ]);

        Session::forget('pending_password_change_user_id');

        if ($user->role === 'student') {
            return redirect()->route('student.dashboard');
        }

        if ($user->role === 'teacher') {
            return redirect()->route('teacher.dashboard');
        }

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function redirectToDashboard(string $role)
    {
        if ($role === 'student') {
            return redirect()->route('student.dashboard');
        }

        if ($role === 'teacher') {
            return redirect()->route('teacher.dashboard');
        }

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect('/')->with('message', 'Invalid user role.');
    }

}
