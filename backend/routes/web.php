<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => '成績查詢系統 API',
        'version' => '1.0.0',
        'endpoints' => [
            'POST /api/grades/search' => '查詢學生成績',
            'GET /api/students' => '獲取所有學生',
            'GET /api/courses' => '獲取所有課程',
            'POST /api/students' => '新增學生',
            'POST /api/courses' => '新增課程',
        ]
    ]);
});
