<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Section;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $sections = Section::where('page', $slug)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pages.dynamic', compact('page', 'sections'));
    }
    public function home()
    {
        $page = \App\Models\Page::where('slug', 'home')
            ->where('is_published', true)
            ->firstOrFail();

        $sections = \App\Models\Section::where('page', 'home')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pages.dynamic', compact('page', 'sections'));
    }
}