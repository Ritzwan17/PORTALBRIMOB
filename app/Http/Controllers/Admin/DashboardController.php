<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, AcademicYear, Semester, Department, Classroom, Subject, Article, Announcement, Banner, Gallery, FeeType, Invoice, Payment, AuditLog, SchoolSetting, Contact};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_siswa' => User::where('role', 'siswa')->count(),
            'total_guru' => User::where('role', 'guru')->count(),
            'total_kelas' => Classroom::whereHas('academicYear', fn($q) => $q->where('is_active', true))->count(),
            'total_mapel' => Subject::where('is_active', true)->count(),
            'total_articles' => Article::count(),
            'total_contacts' => Contact::where('is_read', false)->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'total_revenue' => Payment::where('status', 'verified')->sum('amount'),
        ];
        $recentLogs = AuditLog::with('user')->latest()->take(10)->get();
        $recentArticles = Article::latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recentLogs', 'recentArticles'));
    }

    // === USER MANAGEMENT ===
    public function users(Request $request)
    {
        $query = User::query();
        if ($request->role)
            $query->where('role', $request->role);
        if ($request->search)
            $query->where(fn($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%"));
        $users = $query->orderBy('name')->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function userCreate()
    {
        return view('admin.user-form');
    }

    public function userStore(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,guru,siswa,orangtua,alumni',
            'phone' => 'nullable|max:20',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
        ]);
        AuditLog::log('create', $user);
        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan.');
    }

    public function userEdit(User $user)
    {
        return view('admin.user-form', compact('user'));
    }

    public function userUpdate(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,guru,siswa,orangtua,alumni',
        ]);
        $old = $user->toArray();
        $user->update($request->only('name', 'email', 'role', 'phone', 'is_active'));
        if ($request->password) {
            $user->update(['password' => Hash::make($request->password)]);
        }
        AuditLog::log('update', $user, $old, $user->fresh()->toArray());
        return redirect()->route('admin.users')->with('success', 'User berhasil diupdate.');
    }

    public function userDestroy(User $user)
    {
        AuditLog::log('delete', $user);
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
    }

    // === ACADEMIC MANAGEMENT ===
    public function academicYears()
    {
        $years = AcademicYear::with('semesters')->orderByDesc('start_date')->get();
        $academicYears = $years;
        return view('admin.academic-years', compact('academicYears'));
    }

    public function academicYearStore(Request $request)
    {
        $request->validate(['name' => 'required', 'start_date' => 'required|date', 'end_date' => 'required|date|after:start_date']);
        if ($request->is_active)
            AcademicYear::query()->update(['is_active' => false]);
        $year = AcademicYear::create($request->only('name', 'start_date', 'end_date', 'is_active'));
        Semester::create(['academic_year_id' => $year->id, 'semester' => 1, 'start_date' => $year->start_date, 'end_date' => $year->start_date->addMonths(5), 'is_active' => $request->is_active]);
        Semester::create(['academic_year_id' => $year->id, 'semester' => 2, 'start_date' => $year->start_date->addMonths(6), 'end_date' => $year->end_date, 'is_active' => false]);
        return back()->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function classrooms()
    {
        $classrooms = Classroom::with(['department', 'homeroomTeacher', 'academicYear'])->whereHas('academicYear', fn($q) => $q->where('is_active', true))->get();
        $departments = Department::where('is_active', true)->get();
        $teachers = User::where('role', 'guru')->orderBy('name')->get();
        $academicYear = AcademicYear::active();
        return view('admin.classrooms', compact('classrooms', 'departments', 'teachers', 'academicYear'));
    }

    public function classroomStore(Request $request)
    {
        $request->validate(['name' => 'required', 'department_id' => 'required|exists:departments,id', 'grade_level' => 'required|in:10,11,12']);
        Classroom::create(array_merge($request->only('name', 'department_id', 'grade_level', 'homeroom_teacher_id', 'capacity'), ['academic_year_id' => AcademicYear::active()->id]));
        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function subjects()
    {
        $subjects = Subject::with('department')->orderBy('name')->get();
        $departments = Department::where('is_active', true)->get();
        return view('admin.subjects', compact('subjects', 'departments'));
    }

    public function subjectStore(Request $request)
    {
        $request->validate(['name' => 'required', 'code' => 'required|unique:subjects', 'type' => 'required']);
        Subject::create($request->only('name', 'code', 'department_id', 'grade_level', 'type', 'credit_hours'));
        return back()->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    // === CONTENT MANAGEMENT ===
    public function articles()
    {
        $articles = Article::with('author')->latest()->paginate(20);
        return view('admin.articles', compact('articles'));
    }

    public function articleCreate()
    {
        return view('admin.article-form');
    }

    public function articleStore(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required', 'category' => 'required']);
        $data = $request->only('title', 'content', 'category', 'excerpt', 'is_featured');
        $data['user_id'] = auth()->id();
        $data['status'] = $request->action === 'publish' ? 'published' : 'draft';
        if ($data['status'] === 'published')
            $data['published_at'] = now();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }
        Article::create($data);
        return redirect()->route('admin.articles')->with('success', 'Artikel berhasil disimpan.');
    }

    public function articleEdit(Article $article)
    {
        return view('admin.article-form', compact('article'));
    }

    public function articleUpdate(Request $request, Article $article)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);
        $data = $request->only('title', 'content', 'category', 'excerpt', 'is_featured');
        if ($request->action === 'publish') {
            $data['status'] = 'published';
            $data['published_at'] = $article->published_at ?? now();
        }
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }
        $article->update($data);
        return redirect()->route('admin.articles')->with('success', 'Artikel berhasil diupdate.');
    }

    public function articleDestroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles')->with('success', 'Artikel berhasil dihapus.');
    }

    // === FINANCE MANAGEMENT ===
    public function finance()
    {
        $feeTypes = FeeType::with('academicYear')->get();
        $pendingPayments = Payment::with(['invoice.student', 'invoice.feeType'])->where('status', 'pending')->latest()->get();
        $stats = [
            'total_tagihan' => Invoice::where('status', 'unpaid')->sum('amount'),
            'total_terbayar' => Payment::where('status', 'verified')->sum('amount'),
            'pending' => Payment::where('status', 'pending')->count(),
        ];
        $invoices = \App\Models\Invoice::with(['user', 'feeType'])->latest()->paginate(20);
        return view('admin.finance', compact('invoices', 'pendingPayments'));
    }

    public function paymentVerify(Payment $payment)
    {
        $payment->update(['status' => 'verified', 'verified_by' => auth()->id(), 'verified_at' => now()]);
        $payment->invoice->update(['status' => 'paid']);
        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function paymentReject(Payment $payment)
    {
        $payment->update(['status' => 'rejected', 'verified_by' => auth()->id(), 'verified_at' => now()]);
        return back()->with('success', 'Pembayaran ditolak.');
    }

    // === SETTINGS ===
    public function settings()
    {
        $settings = SchoolSetting::all();
        return view('admin.settings', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            SchoolSetting::set($key, $value);
        }
        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
