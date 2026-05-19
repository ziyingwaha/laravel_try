<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $table = 'courses';

    protected $fillable = [
        'course_name',
        'credits',
        'department',
    ];

    /**
     * 獲取該課程的所有成績記錄
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
