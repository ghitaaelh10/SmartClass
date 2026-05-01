<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Course;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function uploadCv(Request $request)
    {
        $request->validate(['cv' => 'required|mimes:pdf|max:2048']);
        $path = $request->file('cv')->store('cvs', 'public');
        auth()->user()->update(['cv_path' => $path]);
        return back()->with('success', '✅ CV uploadé.');
    }

    public function addGrade(Request $request)
    {
        if ($request->method() === 'DELETE') {
            // Supprimer une note
            $grade = Grade::where('course_id', $request->course_id)
                ->where('student_id', $request->student_id)
                ->first();
            if($grade) {
                $grade->delete();
                return back()->with('success', '🗑️ Note supprimée.');
            }
        } else {
            // Ajouter ou modifier une note
            $request->validate([
                'course_id' => 'required|exists:courses,id',
                'student_id' => 'required|exists:users,id',
                'score' => 'required|numeric|min:0|max:20',
                'comment' => 'nullable|string|max:500'
            ]);

            Grade::updateOrCreate(
                ['course_id' => $request->course_id, 'student_id' => $request->student_id],
                ['score' => $request->score, 'comment' => $request->comment]
            );

            return back()->with('success', '✅ Note enregistrée.');
        }
    }

    public function getStudentsForCourse($course_id)
    {
        $course = Course::with('students.grades')->findOrFail($course_id);
        return view('teacher.grades', compact('course'));
    }
}