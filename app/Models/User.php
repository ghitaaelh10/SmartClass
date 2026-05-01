<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'cv_path', 'photo_path', 'parent_id', 'is_approved'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_approved' => 'boolean',
    ];

    // ✅ Relation Étudiant -> Cours (table pivot: course_student)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_student', 'student_id', 'course_id');
    }

    // ✅ Relation Prof -> Cours enseignés
    public function taughtCourses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    // ✅ CORRECT ICI : Spécifier 'student_id' (PAS user_id)
    public function grades()
    {
        return $this->hasMany(Grade::class, 'student_id');
    }

    // ✅ Relation Parent -> Enfants
    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    // ✅ Relation Étudiant -> Parent
    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function absences()
{
    return $this->hasMany(Absence::class, 'student_id');
}

    // Étudiant -> Absences approuvées
    public function approvedAbsences()
    {
        return $this->hasMany(Absence::class, 'student_id')->where('status', 'approved');
    }

    // Calcul du taux d'absence (pour un étudiant)
    // Calcul du taux d'absence (pour un étudiant)
public function getAbsenceRateAttribute()
{
    // Récupérer les cours de l'étudiant
    $courses = $this->courses;
    
    if ($courses->isEmpty()) {
        return 0;
    }
    
    // Méthode 1 : Calcul basé sur les jours d'absence approuvés vs jours de cours estimés
    // On estime 20 jours de cours par matière par trimestre
    $estimatedSchoolDays = $courses->count() * 20;
    
    if ($estimatedSchoolDays == 0) {
        return 0;
    }
    
    // Compter les jours d'absence approuvés
    $absentDays = $this->absences()
        ->where('status', 'approved')
        ->get()
        ->sum(function($absence) {
            if ($absence->end_date) {
                return $absence->start_date->diffInDays($absence->end_date) + 1;
            }
            return 1;
        });
    
    // Calculer le pourcentage (max 100%)
    $rate = ($absentDays / $estimatedSchoolDays) * 100;
    
    return min(round($rate, 1), 100);
}
}