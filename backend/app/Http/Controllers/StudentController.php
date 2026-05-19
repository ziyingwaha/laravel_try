<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    /**
     * 獲取所有學生
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $students = Student::all();

        return response()->json([
            'success' => true,
            'data' => $students,
        ], 200);
    }

    /**
     * 新增學生
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'student_id' => 'required|string|unique:students,student_id',
            'name' => 'required|string|max:100',
            'class' => 'required|string|max:50',
            'email' => 'required|email|unique:students,email',
        ]);

        $student = Student::create([
            'student_id' => $request->input('student_id'),
            'name' => $request->input('name'),
            'class' => $request->input('class'),
            'email' => $request->input('email'),
        ]);

        return response()->json([
            'success' => true,
            'message' => '學生新增成功',
            'data' => $student,
        ], 201);
    }

    /**
     * 獲取特定學生
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => '學生不存在',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $student,
        ], 200);
    }

    /**
     * 更新學生資訊
     * 
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => '學生不存在',
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|string|max:100',
            'class' => 'sometimes|string|max:50',
            'email' => 'sometimes|email|unique:students,email,' . $id,
        ]);

        $student->update($request->all());

        return response()->json([
            'success' => true,
            'message' => '學生資訊更新成功',
            'data' => $student,
        ], 200);
    }

    /**
     * 刪除學生
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => '學生不存在',
            ], 404);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => '學生刪除成功',
        ], 200);
    }
}
