<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'student_id';   // <--- ADD THIS
    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'user_id', 'college_id','first_name','last_name', 'middle_initial',
        'course', 'year_level'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id', 'student_id');
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'student_id', 'student_id');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class, 'student_id', 'student_id');
    }

    public function performanceReviews()
    {
        return $this->hasMany(PerformanceReview::class, 'student_id', 'student_id');
    }
}
