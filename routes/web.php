<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\ParentUser\DashboardController as ParentDashboard;

// =============================================
// PUBLIC ROUTES (No Login Required)
// =============================================
Route::get('/', [HomeController::class , 'index'])->name('home');
Route::get('/profil', [HomeController::class , 'profile'])->name('profile');
Route::get('/jurusan', [HomeController::class , 'departments'])->name('departments');
Route::get('/jurusan/{department}', [HomeController::class , 'departmentShow'])->name('department.show');
Route::get('/ppdb', [HomeController::class , 'ppdb'])->name('ppdb');
Route::get('/berita', [HomeController::class , 'articles'])->name('articles');
Route::get('/berita/{slug}', [HomeController::class , 'articleShow'])->name('article.show');
Route::get('/galeri', [HomeController::class , 'gallery'])->name('gallery');
Route::get('/kontak', [HomeController::class , 'contact'])->name('contact');
Route::post('/kontak', [HomeController::class , 'contactStore'])->name('contact.store');

// =============================================
// AUTHENTICATION ROUTES
// =============================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class , 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class , 'login']);
});
Route::post('/logout', [LoginController::class , 'logout'])->name('logout')->middleware('auth');

// =============================================
// ADMIN ROUTES
// =============================================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminDashboard::class , 'index'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminDashboard::class , 'users'])->name('users');
    Route::get('/users/create', [AdminDashboard::class , 'userCreate'])->name('users.create');
    Route::post('/users', [AdminDashboard::class , 'userStore'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminDashboard::class , 'userEdit'])->name('users.edit');
    Route::put('/users/{user}', [AdminDashboard::class , 'userUpdate'])->name('users.update');
    Route::delete('/users/{user}', [AdminDashboard::class , 'userDestroy'])->name('users.destroy');

    // Academic Management
    Route::get('/academic-years', [AdminDashboard::class , 'academicYears'])->name('academic-years');
    Route::post('/academic-years', [AdminDashboard::class , 'academicYearStore'])->name('academic-years.store');
    Route::get('/classrooms', [AdminDashboard::class , 'classrooms'])->name('classrooms');
    Route::post('/classrooms', [AdminDashboard::class , 'classroomStore'])->name('classrooms.store');
    Route::get('/subjects', [AdminDashboard::class , 'subjects'])->name('subjects');
    Route::post('/subjects', [AdminDashboard::class , 'subjectStore'])->name('subjects.store');

    // Content Management
    Route::get('/articles', [AdminDashboard::class , 'articles'])->name('articles');
    Route::get('/articles/create', [AdminDashboard::class , 'articleCreate'])->name('articles.create');
    Route::post('/articles', [AdminDashboard::class , 'articleStore'])->name('articles.store');
    Route::get('/articles/{article}/edit', [AdminDashboard::class , 'articleEdit'])->name('articles.edit');
    Route::put('/articles/{article}', [AdminDashboard::class , 'articleUpdate'])->name('articles.update');
    Route::delete('/articles/{article}', [AdminDashboard::class , 'articleDestroy'])->name('articles.destroy');

    // Finance Management
    Route::get('/finance', [AdminDashboard::class , 'finance'])->name('finance');
    Route::post('/payments/{payment}/verify', [AdminDashboard::class , 'paymentVerify'])->name('payments.verify');
    Route::post('/payments/{payment}/reject', [AdminDashboard::class , 'paymentReject'])->name('payments.reject');

    // Settings
    Route::get('/settings', [AdminDashboard::class , 'settings'])->name('settings');
    Route::put('/settings', [AdminDashboard::class , 'settingsUpdate'])->name('settings.update');
});

// =============================================
// STUDENT ROUTES
// =============================================
Route::prefix('student')->middleware(['auth', 'role:siswa'])->name('student.')->group(function () {
    Route::get('/', [StudentDashboard::class , 'index'])->name('dashboard');
    Route::get('/schedule', [StudentDashboard::class , 'schedule'])->name('schedule');
    Route::get('/grades', [StudentDashboard::class , 'grades'])->name('grades');
    Route::get('/attendance', [StudentDashboard::class , 'attendance'])->name('attendance');
    Route::get('/assignments', [StudentDashboard::class , 'assignments'])->name('assignments');
    Route::post('/assignments/{assignment}/submit', [StudentDashboard::class , 'assignmentSubmit'])->name('assignments.submit');
    Route::get('/materials', [StudentDashboard::class , 'materials'])->name('materials');
    Route::get('/finance', [StudentDashboard::class , 'finance'])->name('finance');
    Route::post('/finance/{invoice}/pay', [StudentDashboard::class , 'paymentUpload'])->name('finance.pay');
    Route::get('/extracurriculars', [StudentDashboard::class , 'extracurriculars'])->name('extracurriculars');
    Route::get('/counseling', [StudentDashboard::class , 'counseling'])->name('counseling');
    Route::post('/counseling', [StudentDashboard::class , 'counselingRequest'])->name('counseling.store');
});

// =============================================
// TEACHER ROUTES
// =============================================
Route::prefix('teacher')->middleware(['auth', 'role:guru'])->name('teacher.')->group(function () {
    Route::get('/', [TeacherDashboard::class , 'index'])->name('dashboard');
    Route::get('/schedule', [TeacherDashboard::class , 'schedule'])->name('schedule');
    Route::get('/classrooms', [TeacherDashboard::class , 'classrooms'])->name('classrooms');
    Route::get('/classrooms/{classroom}/attendance', [TeacherDashboard::class , 'attendance'])->name('attendance');
    Route::post('/classrooms/{classroom}/attendance', [TeacherDashboard::class , 'attendanceStore'])->name('attendance.store');
    Route::get('/classrooms/{classroom}/grades', [TeacherDashboard::class , 'gradeInput'])->name('grades');
    Route::post('/classrooms/{classroom}/grades', [TeacherDashboard::class , 'gradeStore'])->name('grades.store');
    Route::get('/materials', [TeacherDashboard::class , 'materials'])->name('materials');
    Route::post('/materials', [TeacherDashboard::class , 'materialStore'])->name('materials.store');
    Route::get('/assignments', [TeacherDashboard::class , 'assignments'])->name('assignments');
    Route::post('/assignments', [TeacherDashboard::class , 'assignmentStore'])->name('assignments.store');
    Route::get('/assignments/{assignment}/review', [TeacherDashboard::class , 'submissionReview'])->name('submissions.review');
    Route::post('/submissions/{submission}/grade', [TeacherDashboard::class , 'submissionGrade'])->name('submissions.grade');
});

// =============================================
// PARENT ROUTES
// =============================================
Route::prefix('parent')->middleware(['auth', 'role:orangtua'])->name('parent.')->group(function () {
    Route::get('/', [ParentDashboard::class , 'index'])->name('dashboard');
    Route::get('/child/{childId}/grades', [ParentDashboard::class , 'childGrades'])->name('grades');
    Route::get('/child/{childId}/attendance', [ParentDashboard::class , 'childAttendance'])->name('attendance');
    Route::get('/child/{childId}/schedule', [ParentDashboard::class , 'childSchedule'])->name('schedule');
    Route::get('/child/{childId}/finance', [ParentDashboard::class , 'childFinance'])->name('finance');
    Route::get('/child/{childId}/counseling', [ParentDashboard::class , 'childCounseling'])->name('counseling');
    Route::get('/child/{childId}/achievements', [ParentDashboard::class , 'childAchievements'])->name('achievements');
});
