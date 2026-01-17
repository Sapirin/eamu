<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home']);

/*
|--------------------------------------------------------------------------
| Courses
|--------------------------------------------------------------------------
*/
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{slug}', [CourseController::class, 'show']);

/*
|--------------------------------------------------------------------------
| News
|--------------------------------------------------------------------------
*/
use App\Models\Post;

Route::get('/news', function () {
    return view('posts.index', [
        'posts' => Post::whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->paginate(9),
    ]);
});
Route::get('/news/{slug}', [PostController::class, 'show']);

/*
|--------------------------------------------------------------------------
| CMS Dynamic Pages (⚠️ MUST BE LAST)
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '[a-z0-9\-]+');
