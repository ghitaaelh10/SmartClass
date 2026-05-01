<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        
        // Enseignant
        elseif ($user->role === 'teacher') {
            $courses = $user->taughtCourses;
            return view('teacher.dashboard', compact('courses', 'user'));
        }
        
        // Étudiant
        elseif ($user->role === 'student') {
            $courses = $user->courses;
            return view('students.dashboard', compact('courses', 'user'));
        }
        
        // Parent
        elseif ($user->role === 'parent') {
            $children = $user->children;
            return view('parents.dashboard', compact('children', 'user'));
        }

        return view('home');
    }
}