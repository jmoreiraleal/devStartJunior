<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $courses = Course::query()
            ->with('category:id,name,slug')
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->string('category'))))
            ->when($request->filled('difficulty'), fn ($q) => $q->where('difficulty_level', $request->string('difficulty')))
            ->where('is_published', true)
            ->paginate(12);

        return response()->json($courses);
    }

    public function store(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if (!UserRole::from($user->role)->canManageCourses()) {
            abort(403, 'Você não tem permissão para criar cursos.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:courses,slug'],
            'description' => ['required', 'string'],
            'difficulty_level' => ['required', 'in:iniciante,intermediario,avancado'],
            'category_id' => ['required', 'exists:categories,id'],
            'thumbnail_url' => ['nullable', 'url'],
            'is_published' => ['boolean'],
        ]);

        $data['author_id'] = $user->id;

        $course = Course::create($data);

        return response()->json($course, 201);
    }
}
