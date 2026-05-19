<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $table = 'grades';

    protected $fillable = [
        'student_id',
        'course_id',
        'score',
        'remark',
    ];

    /**
     * 獲取學生資訊
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * 獲取課程資訊
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * 根據成績分級
     */
    public function getGradeAttribute()
    {
        if ($this->score >= 85) {
            return 'A';
        } elseif ($this->score >= 75) {
            return 'B';
        } else {
            return 'C';
        }
    }

    /**
     * 獲取成績評語
     */
    public function getRemarkFromScore()
    {
        if ($this->score >= 85) {
            return '優秀';
        } elseif ($this->score >= 75) {
            return '良好';
        } else {
            return '及格';
        }
    }
}
