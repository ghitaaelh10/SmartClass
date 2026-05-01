<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenceController extends Controller
{
    /**
     * Afficher le formulaire de demande
     */
    public function create()
    {
        $courses = Auth::user()->courses;
        return view('students.absence-request', compact('courses'));
    }

    /**
     * Enregistrer une demande
     */
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'type' => 'required|in:maladie,famille,personnel,autre',
            'reason' => 'required|string|max:500',
        ]);

        Absence::create([
            'student_id' => Auth::id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'type' => $request->type,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return back()->with('success', '✅ Demande envoyée');
    }

    /**
     * Liste des absences
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'parent') {
            $studentIds = $user->children->pluck('id');
            $absences = Absence::whereIn('student_id', $studentIds)
                ->with('student', 'course')
                ->latest()
                ->paginate(10);
        } else {
            $absences = $user->absences()
                ->with('course')
                ->latest()
                ->paginate(10);
        }

        return view('students.absences', compact('absences'));
    }

    /**
     * Admin: Liste des demandes
     */
    public function adminIndex()
    {
        $absences = Absence::with('student', 'course')
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);
        
        return view('admin.absences', compact('absences'));
    }

    /**
     * Admin: Valider/Refuser
     */
    public function review(Request $request, Absence $absence)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $absence->update([
            'status' => $request->status,
            'reviewed_by' => Auth::id(),
        ]);

        return back()->with('success', 'Demande traitée');
    }

    /**
     * Admin: Historique
     */
    public function adminHistory()
    {
        $absences = Absence::with('student', 'course')
            ->where('status', '!=', 'pending')
            ->latest()
            ->paginate(15);
        
        return view('admin.absences-history', compact('absences'));
    }
}