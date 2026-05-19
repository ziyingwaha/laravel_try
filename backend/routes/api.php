<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

Route::prefix('api')->group(function () {
    
    // 成績查詢 - 最重要的功能
    Route::post('/grades/search', [GradeController::class, 'search'])->name('grades.search');
    
    // 學生管理路由
    Route::prefix('students')->group(function () {
        Route::get('', [StudentController::class, 'index'])->name('students.index');
        Route::post('', [StudentController::class, 'store'])->name('students.store');
        Route::get('{id}', [StudentController::class, 'show'])->name('students.show');
        Route::put('{id}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('{id}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::get('{id}/grades', [GradeController::class, 'getStudentGrades'])->name('students.grades');
    });

    // 課程管理路由
    Route::prefix('courses')->group(function () {
        Route::get('', [CourseController::class, 'index'])->name('courses.index');
        Route::post('', [CourseController::class, 'store'])->name('courses.store');
        Route::put('{id}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('{id}', [CourseController::class, 'destroy'])->name('courses.destroy');
    });

    // 成績管理路由
    Route::prefix('grades')->group(function () {
        Route::get('all', [GradeController::class, 'getAllStudents'])->name('grades.all');
        Route::post('', [GradeController::class, 'addGrade'])->name('grades.store');
        Route::put('{id}', [GradeController::class, 'updateGrade'])->name('grades.update');
    });
});

// 健康檢查路由
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});
