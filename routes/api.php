<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\{User, Article, Department, AcademicYear, Classroom, Subject, Schedule, Attendance, Grade, Invoice, Banner, Announcement};

// =============================================
// PUBLIC API ENDPOINTS
// =============================================
Route::prefix('v1')->group(function () {

    // Public Info
    Route::get('/banners', fn() => Banner::active()->get());
    Route::get('/articles', fn(Request $r) => Article::published()->when($r->category, fn($q, $c) => $q->where('category', $c))->latest('published_at')->paginate($r->per_page ?? 10));
    Route::get('/articles/{slug}', fn($slug) => Article::where('slug', $slug)->published()->firstOrFail());
    Route::get('/departments', fn() => Department::where('is_active', true)->get());
    Route::get('/departments/{department}', fn(Department $department) => $department);
    Route::get('/announcements', fn() => Announcement::active()->latest()->get());

    // Statistics
    Route::get('/stats', function () {
            return response()->json([
            'students' => User::where('role', 'siswa')->where('is_active', true)->count(),
            'teachers' => User::where('role', 'guru')->where('is_active', true)->count(),
            'departments' => Department::where('is_active', true)->count(),
            'classrooms' => Classroom::whereHas('academicYear', fn($q) => $q->where('is_active', true))->count(),
            ]);
        }
        );

        // Authenticated API
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/user', fn(Request $request) => $request->user());

            Route::get('/schedules', function (Request $request) {
                    $user = $request->user();
                    if ($user->isSiswa()) {
                        $cs = \App\Models\ClassStudent::where('user_id', $user->id)->whereHas('classroom.academicYear', fn($q) => $q->where('is_active', true))->first();
                        return $cs ?Schedule::where('classroom_id', $cs->classroom_id)->with(['subject', 'teacher'])->orderBy('start_time')->get()->groupBy('day') : [];
                    }
                    if ($user->isGuru()) {
                        return Schedule::where('user_id', $user->id)->whereHas('academicYear', fn($q) => $q->where('is_active', true))->with(['subject', 'classroom'])->orderBy('start_time')->get()->groupBy('day');
                    }
                    return [];
                }
                );

                Route::get('/grades', function (Request $request) {
                    return Grade::where('user_id', $request->user()->id)->with('subject')->get();
                }
                );

                Route::get('/attendances', function (Request $request) {
                    return Attendance::where('user_id', $request->user()->id)->with('subject')->latest('date')->paginate(30);
                }
                );

                Route::get('/invoices', function (Request $request) {
                    return Invoice::where('user_id', $request->user()->id)->with('feeType')->get();
                }
                );
            }
            );        });
