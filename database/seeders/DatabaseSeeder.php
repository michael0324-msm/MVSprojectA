<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Course_Student;
use App\Models\Degree;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Student;
use App\Models\User;
use App\Models\UserAccounts;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = UserAccounts::updateOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@example.com',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'is_active' => 1,
                'must_change_password' => false,
            ]
        );

        $michaelAccount = UserAccounts::updateOrCreate(
            ['username' => 'michael'],
            [
                'email' => 'michael@example.com',
                'password' => Hash::make('michael12345'),
                'role' => 'student',
                'is_active' => 1,
                'must_change_password' => false,
            ]
        );

        $degree = Degree::updateOrCreate(
            ['degree_title' => 'BSIT']
        );

        $student = Student::updateOrCreate(
            ['user_account_id' => $michaelAccount->id],
            [
                'fname' => 'Michael',
                'mname' => 'A',
                'lname' => 'Student',
                'contactno' => '09123456789',
                'degree_id' => $degree->id,
                'photo' => null,
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'michael@example.com'],
            [
                'name' => 'michael',
                'password' => Hash::make('michael12345'),
            ]
        );

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => 'time is gold.',
                'avatar' => null,
            ]
        );

        Post::updateOrCreate(
            ['user_id' => $user->id, 'title' => 'Welcome Post'],
            [
                'content' => 'wellcome to LARAVEL.',
            ]
        );

        Post::updateOrCreate(
            ['user_id' => $user->id, 'title' => 'Second Post'],
            [
                'content' => 'wellcome to mobile legends.',
            ]
        );

        $elec1 = Course::query()->firstOrCreate([
            'course_name' => 'Elec 1',
        ]);

        $elec2 = Course::query()->firstOrCreate([
            'course_name' => 'Elec 2',
        ]);

        Course_Student::query()->firstOrCreate([
            'course_id' => $elec1->id,
            'student_id' => $student->id,
        ]);

        Course_Student::query()->firstOrCreate([
            'course_id' => $elec2->id,
            'student_id' => $student->id,
        ]);
    }
}
