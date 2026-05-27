<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\TeacherController;

Route::get('/', [UserController::class, 'login'])->name('login');
Route::post('/login', [UserController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');
Route::view('/aboutUs', 'aboutUs')->name('aboutUs');

Route::get('/change-password', [UserController::class, 'showChangePasswordForm'])->name('password.change.form');
Route::post('/change-password', [UserController::class, 'updatePassword'])->name('password.change.update');

Route::middleware('sessionUser')->group(function () {
    Route::get('/student/dashboard', [PagesController::class, 'studentDashboard'])
        ->middleware('role:student')
        ->name('student.dashboard');

    Route::get('/teacher/dashboard', [PagesController::class, 'teacherDashboard'])
        ->middleware('role:teacher')
        ->name('teacher.dashboard');

    Route::get('/admin/dashboard', [PagesController::class, 'adminDashboard'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
    Route::get('/admin/dashboard/accounts-table', [PagesController::class, 'adminAccountsTable'])
        ->middleware('role:admin')
        ->name('admin.dashboard.accounts-table');
});

Route::middleware(['sessionUser', 'role:admin'])->group(function () {
    Route::resource('/student', StudentController::class);
    Route::resource('/degree', DegreeController::class);
    Route::resource('/teacher', TeacherController::class);
    Route::get('/accounts/{account}', [UserController::class, 'show'])->name('accounts.show');
    Route::get('/accounts/{account}/edit', [UserController::class, 'edit'])->name('accounts.edit');
    Route::put('/accounts/{account}', [UserController::class, 'update'])->name('accounts.update');
    Route::delete('/accounts/{account}', [UserController::class, 'destroy'])->name('accounts.destroy');
});

Route::get('genPDF', [PagesController::class, 'genPDF']);
Route::get('genExcel', [PagesController::class, 'exportStudents']);

Route::get('/user_profile', [PagesController::class, 'userProfile']);
Route::get('/user_post', [PagesController::class, 'userPost']);
Route::get('/student_courses', [PagesController::class, 'studentCourses']);
