<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompetitorStudent extends Model
{
    use SoftDeletes;

    protected $table = 'competitor_students';

    protected $guarded = ['id'];

    public function sourceStudent()
    {
        return $this->belongsTo(Student::class, 'source_student_id')
                    ->withTrashed();
    }

    public function collegeData()
    {
        return $this->belongsTo(College::class, 'college_name');
    }

    public function batchData()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function sessionData()
{
    return $this->belongsTo(StudentSession::class, 'session', 'id');
}

public function getTechnologyNamesAttribute()
{
    $technologyIds = $this->technology;

    if (empty($technologyIds)) {
        return '';
    }

    if (!is_array($technologyIds)) {
        $technologyIds = explode(',', $technologyIds);
    }

    return Course::whereIn('id', $technologyIds)
        ->pluck('course_name')
        ->implode(', ');
}
}