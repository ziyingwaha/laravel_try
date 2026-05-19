<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GradeController extends Controller
{
    /**
     * 根據學號查詢學生成績
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'student_id' => 'required|string',
        ]);

        $studentId = $request->input('student_id');

        // 根據學號查找學生
        $student = Student::where('student_id', $studentId)->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => '查無此學號：' . $studentId,
            ], 404);
        }

        // 獲取學生的所有成績
        $grades = $student->grades()
            ->with('course')
            ->get()
            ->map(function ($grade) {
                return [
                    'id' => $grade->id,
                    'course' => $grade->course->course_name,
                    'credits' => $grade->course->credits,
                    'score' => $grade->score,
                    'grade' => $this->getGrade($grade->score),
                    'remark' => $this->getRemark($grade->score),
                ];
            });

        // 計算統計資訊
        $totalCredits = $student->getTotalCredits();
        $averageGrade = $student->getAverageGrade();

        return response()->json([
            'success' => true,
            'data' => [
                'student_id' => $student->student_id,
                'name' => $student->name,
                'class' => $student->class,
                'email' => $student->email,
                'grades' => $grades,
                'statistics' => [
                    'average_grade' => $averageGrade,
                    'total_credits' => $totalCredits,
                    'course_count' => count($grades),
                ],
            ],
        ], 200);
    }

    /**
     * 獲取所有學生列表
     * 
     * @return JsonResponse
     */
    public function getAllStudents(): JsonResponse
    {
        $students = Student::with('grades.course')
            ->get()
            ->map(function ($student) {
                return [
                    'student_id' => $student->student_id,
                    'name' => $student->name,
                    'class' => $student->class,
                    'email' => $student->email,
                    'average_grade' => $student->getAverageGrade(),
                    'total_credits' => $student->getTotalCredits(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $students,
        ], 200);
    }

    /**
     * 獲取特定學生的詳細成績
     * 
     * @param int $student_id
     * @return JsonResponse
     */
    public function getStudentGrades($student_id): JsonResponse
    {
        $student = Student::find($student_id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => '學生不存在',
            ], 404);
        }

        $grades = $student->grades()
            ->with('course')
            ->get()
            ->map(function ($grade) {
                return [
                    'id' => $grade->id,
                    'course' => $grade->course->course_name,
                    'credits' => $grade->course->credits,
                    'score' => $grade->score,
                    'grade' => $this->getGrade($grade->score),
                    'remark' => $this->getRemark($grade->score),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'student' => $student,
                'grades' => $grades,
            ],
        ], 200);
    }

    /**
     * 添加成績
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function addGrade(Request $request): JsonResponse
    {
        $request->validate([
            'student_id' => 'required|integer|exists:students,id',
            'course_id' => 'required|integer|exists:courses,id',
            'score' => 'required|numeric|min:0|max:100',
        ]);

        $grade = Grade::create([
            'student_id' => $request->input('student_id'),
            'course_id' => $request->input('course_id'),
            'score' => $request->input('score'),
        ]);

        return response()->json([
            'success' => true,
            'message' => '成績新增成功',
            'data' => $grade,
        ], 201);
    }

    /**
     * 更新成績
     * 
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function updateGrade(Request $request, $id): JsonResponse
    {
        $grade = Grade::find($id);

        if (!$grade) {
            return response()->json([
                'success' => false,
                'message' => '成績記錄不存在',
            ], 404);
        }

        $request->validate([
            'score' => 'required|numeric|min:0|max:100',
        ]);

        $grade->update([
            'score' => $request->input('score'),
        ]);

        return response()->json([
            'success' => true,
            'message' => '成績更新成功',
            'data' => $grade,
        ], 200);
    }

    /**
     * 根據分數獲取等級
     * 
     * @param float $score
     * @return string
     */
    private function getGrade($score): string
    {
        if ($score >= 85) {
            return 'A';
        } elseif ($score >= 75) {
            return 'B';
        } else {
            return 'C';
        }
    }

    /**
     * 根據分數獲取評語
     * 
     * @param float $score
     * @return string
     */
    private function getRemark($score): string
    {
        if ($score >= 85) {
            return '優秀';
        } elseif ($score >= 75) {
            return '良好';
        } else {
            return '及格';
        }
    }
}
