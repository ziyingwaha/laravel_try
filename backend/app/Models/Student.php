<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $fillable = [
        'student_id',
        'name',
        'class',
        'email',
    ];

    /**
     * 獲取該學生的所有成績
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * 計算平均成績
     */
    public function getAverageGrade()
    {
        $total = 0;
        $totalCredits = 0;

        foreach ($this->grades as $grade) {
            $total += $grade->score * $grade->course->credits;
            $totalCredits += $grade->course->credits;
        }

        return $totalCredits > 0 ? round($total / $totalCredits, 1) : 0;
    }

    /**
     * 獲取總學分
     */
    public function getTotalCredits()
    {
        return $this->grades->sum(function ($grade) {
            return $grade->course->credits;
        });
    }
}
