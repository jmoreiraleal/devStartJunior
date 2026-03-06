<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;

class LessonController extends Controller
{
    public function index(Course $course): JsonResponse
    {
        $course->load(['lessons.materials']);

        return response()->json([
            'course' => $course,
            'lessons' => $course->lessons,
        ]);
    }
}
