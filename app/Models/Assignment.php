<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = ['class_id', 'title', 'description', 'file_path', 'file_name', 'due_date'];

    protected $casts = ['due_date' => 'datetime'];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'class_id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function submissionByStudent(int $studentId)
    {
        return $this->submissions()->where('student_id', $studentId)->first();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
