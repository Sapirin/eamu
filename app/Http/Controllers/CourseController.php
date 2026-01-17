<?php

namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\Faculty;
use App\Models\CourseCategory;

class CourseController extends Controller
{

public function index(Request $request)
{
    $query = Course::query()
        ->where('is_published', true)
        ->with(['faculty', 'category']);

    // 🔍 Search
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // 🏫 Filter by Faculty (slug)
    if ($request->filled('faculty')) {
        $query->whereHas('faculty', function ($q) use ($request) {
            $q->where('slug', $request->faculty);
        });
    }

    // 🎓 Filter by Level (course category slug)
    if ($request->filled('level')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('slug', $request->level);
        });
    }

    return view('courses.index', [
        'courses' => $query->paginate(9)->withQueryString(),
        'faculties' => Faculty::orderBy('name')->get(),
        'levels' => CourseCategory::orderBy('name')->get(),
    ]);
}
public function show(string $slug)
{
    $course = \App\Models\Course::where('slug', $slug)
        ->where('is_published', true)
        ->with(['faculty', 'category'])
        ->firstOrFail();

    return view('courses.show', compact('course'));
}

}