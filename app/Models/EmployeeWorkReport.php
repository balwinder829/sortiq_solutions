<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeWorkReport extends Model
{
    protected $table = 'employee_work_reports';

    protected $fillable = [
        'employee_id',
        'report_date',
        'report_content',
        'status',
        'admin_note',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'report_date' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
