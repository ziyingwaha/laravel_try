<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    /**
     * 獲取所有課程
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $courses = Course::all();

        return response()->json([
            'success' => true,
            'data' => $courses,
        ], 200);
    }

    /**
     * 新增課程
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'course_name' => 'required|string|max:100',
            'credits' => 'required|integer|min:1',
            'department' => 'required|string|max:100',
        ]);

        $course = Course::create([
            'course_name' => $request->input('course_name'),
            'credits' => $request->input('credits'),
            'department' => $request->input('department'),
        ]);

        return response()->json([
            'success' => true,
            'message' => '課程新增成功',
            'data' => $course,
        ], 201);
    }

    /**
     * 更新課程
     * 
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => '課程不存在',
            ], 404);
        }

        $request->validate([
            'course_name' => 'sometimes|string|max:100',
            'credits' => 'sometimes|integer|min:1',
            'department' => 'sometimes|string|max:100',
        ]);

        $course->update($request->all());

        return response()->json([
            'success' => true,
            'message' => '課程更新成功',
            'data' => $course,
        ], 200);
    }

    /**
     * 刪除課程
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => '課程不存在',
            ], 404);
        }

        $course->delete();

        return response()->json([
            'success' => true,
            'message' => '課程刪除成功',
        ], 200);
    }
}
