<?php

namespace App\Http\Controllers;

use App\Models\{Article, Banner, Department, SchoolSetting, User, Classroom, Extracurricular};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->get();
        $articles = Article::published()->latest('published_at')->take(6)->get();
        $announcements = \App\Models\Announcement::active()->latest()->take(3)->get();
        $departments = Department::where('is_active', true)->get();
        $stats = [
            'students' => User::where('role', 'siswa')->where('is_active', true)->count(),
            'teachers' => User::where('role', 'guru')->where('is_active', true)->count(),
            'departments' => Department::where('is_active', true)->count(),
            'classrooms' => Classroom::whereHas('academicYear', fn($q) => $q->where('is_active', true))->count(),
        ];

        return view('public.home', compact('banners', 'articles', 'announcements', 'departments', 'stats'));
    }

    public function profile()
    {
        $settings = SchoolSetting::pluck('value', 'key');
        return view('public.profile', compact('settings'));
    }

    public function departments()
    {
        $departments = Department::where('is_active', true)->get();
        return view('public.departments', compact('departments'));
    }

    public function departmentShow(Department $department)
    {
        return view('public.department-show', compact('department'));
    }

    public function ppdb()
    {
        $settings = SchoolSetting::pluck('value', 'key');
        $departments = Department::where('is_active', true)->get();
        return view('public.ppdb', compact('settings', 'departments'));
    }

    public function articles(Request $request)
    {
        $query = Article::published()->latest('published_at');
        if ($request->category) {
            $query->where('category', $request->category);
        }
        $articles = $query->paginate(9);
        return view('public.articles', compact('articles'));
    }

    public function articleShow($slug)
    {
        $article = Article::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $article->increment('views');
        $related = Article::published()->where('category', $article->category)->where('id', '!=', $article->id)->take(3)->get();
        return view('public.article-show', compact('article', 'related'));
    }

    public function gallery()
    {
        $galleries = \App\Models\Gallery::where('is_active', true)->orderBy('sort_order')->paginate(12);
        return view('public.gallery', compact('galleries'));
    }

    public function contact()
    {
        $settings = SchoolSetting::pluck('value', 'key');
        return view('public.contact', compact('settings'));
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'subject' => 'required|max:255',
            'message' => 'required|min:10',
        ]);
        \App\Models\Contact::create($request->only('name', 'email', 'phone', 'subject', 'message'));
        return back()->with('success', 'Pesan Anda telah terkirim. Terima kasih!');
    }
}
