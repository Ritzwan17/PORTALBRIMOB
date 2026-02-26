<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Schedule, SubjectTeacher, ClassStudent, Classroom, Subject, Attendance, Grade, Semester, Material, Assignment, AssignmentSubmission};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $myClasses = SubjectTeacher::where('user_id', $user->id)
            ->whereHas('academicYear', fn($q) => $q->where('is_active', true))
            ->with(['classroom', 'subject'])->get();

        $todaySchedules = Schedule::where('user_id', $user->id)
            ->whereHas('academicYear', fn($q) => $q->where('is_active', true))
            ->where('day', now()->locale('id')->isoFormat('dddd'))
            ->with(['subject', 'classroom'])
            ->orderBy('start_time')->get();

        $totalStudents = $myClasses->pluck('classroom_id')->unique()
            ->map(fn($cid) => ClassStudent::where('classroom_id', $cid)->count())->sum();

        return view('teacher.dashboard', compact('user', 'myClasses', 'todaySchedules', 'totalStudents'));
    }

    public function schedule()
    {
        $schedules = Schedule::where('user_id', auth()->id())
            ->whereHas('academicYear', fn($q) => $q->where('is_active', true))
            ->with(['subject', 'classroom'])->orderBy('start_time')->get();
        return view('teacher.schedule', compact('schedules'));
    }

    public function classrooms()
    {
        $classroomIds = SubjectTeacher::where('user_id', auth()->id())
            ->whereHas('academicYear', fn($q) => $q->where('is_active', true))
            ->pluck('classroom_id')->unique();
        $classrooms = Classroom::whereIn('id', $classroomIds)->with(['department', 'students'])->get();
        return view('teacher.classrooms', compact('classrooms'));
    }

    public function attendance(Classroom $classroom)
    {
        $students = ClassStudent::where('classroom_id', $classroom->id)->with('user')->get()->pluck('user');
        $subjects = SubjectTeacher::where('user_id', auth()->id())->where('classroom_id', $classroom->id)->with('subject')->get()->pluck('subject');
        return view('teacher.attendance', compact('classroom', 'students', 'subjects'));
    }

    public function attendanceStore(Request $request, Classroom $classroom)
    {
        $request->validate(['date' => 'required|date', 'subject_id' => 'required']);
        foreach ($request->students as $data) {
            Attendance::updateOrCreate(
            ['user_id' => $data['user_id'], 'date' => $request->date, 'subject_id' => $request->subject_id],
            ['classroom_id' => $classroom->id, 'status' => $data['status'], 'notes' => $data['notes'] ?? null, 'recorded_by' => auth()->id()]
            );
        }
        return back()->with('success', 'Absensi berhasil disimpan!');
    }

    public function gradeInput(Classroom $classroom)
    {
        $students = ClassStudent::where('classroom_id', $classroom->id)->with('user')->get()->pluck('user');
        $subjects = SubjectTeacher::where('user_id', auth()->id())->where('classroom_id', $classroom->id)->with('subject')->get()->pluck('subject');
        $semesters = Semester::whereHas('academicYear', fn($q) => $q->where('is_active', true))->get();
        return view('teacher.grades', compact('classroom', 'students', 'subjects', 'semesters'));
    }

    public function gradeStore(Request $request, Classroom $classroom)
    {
        $request->validate(['subject_id' => 'required', 'semester_id' => 'required']);
        foreach ($request->grades as $data) {
            $final = null;
            if ($data['assignment_grade'] && $data['mid_exam_grade'] && $data['final_exam_grade']) {
                $final = ($data['assignment_grade'] * 0.3) + ($data['mid_exam_grade'] * 0.3) + ($data['final_exam_grade'] * 0.4);
            }
            Grade::updateOrCreate(
            ['user_id' => $data['user_id'], 'subject_id' => $request->subject_id, 'semester_id' => $request->semester_id],
                array_merge($data, ['classroom_id' => $classroom->id, 'teacher_id' => auth()->id(), 'final_grade' => $final])
            );
        }
        return back()->with('success', 'Nilai berhasil disimpan!');
    }

    public function materials()
    {
        $user = auth()->user();
        $materials = Material::where('user_id', $user->id)->with('subject')->latest()->get();
        $subjects = SubjectTeacher::where('user_id', $user->id)->whereHas('academicYear', fn($q) => $q->where('is_active', true))->with('subject')->get()->pluck('subject');
        $classrooms = SubjectTeacher::where('user_id', $user->id)->whereHas('academicYear', fn($q) => $q->where('is_active', true))->with('classroom')->get()->pluck('classroom')->unique('id');
        return view('teacher.materials', compact('materials', 'subjects', 'classrooms'));
    }

    public function materialStore(Request $request)
    {
        $request->validate(['title' => 'required', 'subject_id' => 'required']);
        $data = $request->only('title', 'description', 'subject_id', 'classroom_id');
        $data['user_id'] = auth()->id();
        if ($request->hasFile('file'))
            $data['file_path'] = $request->file('file')->store('materials', 'public');
        Material::create($data);
        return back()->with('success', 'Materi berhasil diupload!');
    }

    public function assignments()
    {
        $user = auth()->user();
        $assignments = Assignment::where('user_id', $user->id)->with(['subject', 'classroom', 'submissions'])->latest()->get();
        $subjects = SubjectTeacher::where('user_id', $user->id)->whereHas('academicYear', fn($q) => $q->where('is_active', true))->with('subject')->get()->pluck('subject');
        $classrooms = SubjectTeacher::where('user_id', $user->id)->whereHas('academicYear', fn($q) => $q->where('is_active', true))->with('classroom')->get()->pluck('classroom')->unique('id');
        return view('teacher.assignments', compact('assignments', 'subjects', 'classrooms'));
    }

    public function assignmentStore(Request $request)
    {
        $request->validate(['title' => 'required', 'subject_id' => 'required', 'due_date' => 'required']);
        $data = $request->only('title', 'description', 'subject_id', 'classroom_id', 'due_date');
        $data['user_id'] = auth()->id();
        if ($request->hasFile('file'))
            $data['file_path'] = $request->file('file')->store('assignments', 'public');
        Assignment::create($data);
        return back()->with('success', 'Tugas berhasil dibuat!');
    }

    public function submissionReview(Assignment $assignment)
    {
        $submissions = $assignment->submissions()->with('student')->get();
        return view('teacher.submissions', compact('assignment', 'submissions'));
    }

    public function submissionGrade(Request $request, AssignmentSubmission $submission)
    {
        $request->validate(['grade' => 'required|numeric|min:0|max:100']);
        $submission->update(['grade' => $request->grade, 'graded_at' => now()]);
        return back()->with('success', 'Nilai tugas berhasil disimpan!');
    }
}
