<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Course;
use App\Models\Grade;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 創建課程
        $courses = [
            ['course_name' => '程式設計', 'credits' => 3, 'department' => '資訊系'],
            ['course_name' => '資料結構', 'credits' => 3, 'department' => '資訊系'],
            ['course_name' => '資料庫應用', 'credits' => 3, 'department' => '資訊系'],
            ['course_name' => '網頁設計', 'credits' => 2, 'department' => '資訊系'],
            ['course_name' => '線性代數', 'credits' => 3, 'department' => '數學系'],
            ['course_name' => '微積分', 'credits' => 4, 'department' => '數學系'],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }

        // 創建學生及成績
        $students = [
            [
                'student_id' => 'S001',
                'name' => '王小明',
                'class' => '資訊二甲',
                'email' => 'wang@example.com',
                'grades' => [
                    ['course_id' => 1, 'score' => 85],
                    ['course_id' => 2, 'score' => 92],
                    ['course_id' => 3, 'score' => 78],
                    ['course_id' => 4, 'score' => 88],
                    ['course_id' => 5, 'score' => 75],
                ]
            ],
            [
                'student_id' => 'S002',
                'name' => '林小芬',
                'class' => '資訊二乙',
                'email' => 'lin@example.com',
                'grades' => [
                    ['course_id' => 1, 'score' => 95],
                    ['course_id' => 2, 'score' => 89],
                    ['course_id' => 3, 'score' => 91],
                    ['course_id' => 4, 'score' => 87],
                    ['course_id' => 6, 'score' => 88],
                ]
            ],
            [
                'student_id' => 'S003',
                'name' => '陳大衛',
                'class' => '資訊二甲',
                'email' => 'chen@example.com',
                'grades' => [
                    ['course_id' => 1, 'score' => 70],
                    ['course_id' => 2, 'score' => 72],
                    ['course_id' => 3, 'score' => 80],
                    ['course_id' => 5, 'score' => 65],
                ]
            ],
            [
                'student_id' => 'S004',
                'name' => '李美婷',
                'class' => '資訊二乙',
                'email' => 'lee@example.com',
                'grades' => [
                    ['course_id' => 1, 'score' => 88],
                    ['course_id' => 2, 'score' => 86],
                    ['course_id' => 3, 'score' => 84],
                    ['course_id' => 4, 'score' => 90],
                    ['course_id' => 5, 'score' => 82],
                    ['course_id' => 6, 'score' => 85],
                ]
            ],
        ];

        foreach ($students as $studentData) {
            $grades = $studentData['grades'];
            unset($studentData['grades']);

            $student = Student::create($studentData);

            foreach ($grades as $grade) {
                Grade::create([
                    'student_id' => $student->id,
                    'course_id' => $grade['course_id'],
                    'score' => $grade['score'],
                ]);
            }
        }
    }
}
