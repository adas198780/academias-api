<?php

namespace App\Http\Controllers;

use App\Models\Academy;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Student;

class CourseController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Course::all(), 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'academy_id' => 'required|integer|exists:academies,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'capacity' => 'required|integer|min:1',
        ]);

        $academy = Academy::find($validated['academy_id']);

        if ($academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'You are not the owner of this academy',
            ], 403);
        }

        $course = Course::create($validated);

        return response()->json($course, 201);
    }

    public function show(Course $course): JsonResponse
    {
        return response()->json($course, 200);
    }

    public function update(Request $request, Course $course): JsonResponse
    {
        if ($course->academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'You are not the owner of this course',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'start_date' => 'sometimes|required|date|before_or_equal:' . $request->input('end_date', $course->end_date),
            'end_date' => 'sometimes|required|date|after_or_equal:' . $request->input('start_date', $course->start_date),
            'capacity' => 'sometimes|required|integer|min:1',
        ]);

        $course->update($validated);

        return response()->json($course, 200);
    }

    public function destroy(Request $request, Course $course): JsonResponse
    {
        if ($course->academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'You are not the owner of this course',
            ], 403);
        }

        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully',
        ], 200);
    }

        public function students(Course $course): JsonResponse
    {
        return response()->json($course->students, 200);
    }

    public function enroll(Request $request, Course $course, Student $student): JsonResponse
    {
        if ($course->academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'You are not the owner of this course',
            ], 403);
        }

        if ($course->students()->where('students.id', $student->id)->exists()) {
            return response()->json([
                'message' => 'The student is already enrolled in this course',
            ], 409);
        }

        if ($course->students()->count() >= $course->capacity) {
            return response()->json([
                'message' => 'The course is full',
            ], 409);
        }

        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        return response()->json([
            'message' => 'Student enrolled successfully',
            'course_id' => $course->id,
            'student_id' => $student->id,
        ], 201);
    }

    public function unenroll(Request $request, Course $course, Student $student): JsonResponse
    {
        if ($course->academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'You are not the owner of this course',
            ], 403);
        }

        if (! $course->students()->where('students.id', $student->id)->exists()) {
            return response()->json([
                'message' => 'The student is not enrolled in this course',
            ], 404);
        }

        $course->students()->detach($student->id);

        return response()->json([
            'message' => 'Student unenrolled successfully',
        ], 200);
    }
}