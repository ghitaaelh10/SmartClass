<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::all();
        $courses = Course::with('teacher', 'students')->get();
        return view('admin.dashboard', compact('users', 'courses'));
    }

    public function createCourse(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'teacher_id' => 'required|exists:users,id',
            'description' => 'nullable|string'
        ]);

        Course::create([
            'name' => $request->name,
            'description' => $request->description,
            'teacher_id' => $request->teacher_id
        ]);

        return back()->with('success', '✅ Cours créé avec succès.');
    }

    public function assignStudent(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id'
        ]);

        $student = User::findOrFail($request->student_id);
        $student->courses()->syncWithoutDetaching([$request->course_id]);

        return back()->with('success', 'Étudiant affecté au cours. ✅');
    }

    public function approveTeacher($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'role' => 'teacher',
            'is_approved' => true
        ]);

        return back()->with('success', 'Enseignant validé. ✅');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role === 'admin') {
            return back()->with('error', 'Impossible de supprimer un administrateur. ❌');
        }

        $user->delete();
        return back()->with('success', 'Utilisateur supprimé. ✅');
    }
}
