<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    protected $fillable = [
        'student_id', 'course_id', 'start_date', 'end_date', 
        'type', 'reason', 'justificatif_path', 'status', 
        'admin_comment', 'reviewed_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Relations
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Helpers
    public function getDurationAttribute()
    {
        if (!$this->end_date) return 1;
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'approved' => '<span class="badge-modern badge-success">✓ Validée</span>',
            'rejected' => '<span class="badge-modern badge-danger">✗ Refusée</span>',
            default => '<span class="badge-modern badge-warning">⏳ En attente</span>',
        };
    }
}