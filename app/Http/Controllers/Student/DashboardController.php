<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{ClassStudent, Schedule, Grade, Attendance, Assignment, Material, Invoice, Extracurricular, CounselingRecord};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $classStudent = ClassStudent::where('user_id', $user->id)
            ->whereHas('classroom.academicYear', fn($q) => $q->where('is_active', true))
            ->with('classroom.department')
            ->first();

        $todaySchedules = $classStudent ?Schedule::where('classroom_id', $classStudent->classroom_id)
            ->where('day', now()->locale('id')->isoFormat('dddd'))
            ->with(['subject', 'teacher'])
            ->orderBy('start_time')->get() : collect();

        $grades = Grade::where('user_id', $user->id)->with('subject')->get();
        $gradeAvg = $grades->avg('final_grade') ? number_format($grades->avg('final_grade'), 1) : '-';

        $attendances = Attendance::where('user_id', $user->id)->get();
        $attendanceSummary = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'alpa' => $attendances->where('status', 'alpa')->count(),
        ];

        $activeAssignments = $classStudent ?Assignment::where('classroom_id', $classStudent->classroom_id)
            ->where('due_date', '>=', now())
            ->with('subject')
            ->orderBy('due_date')->take(5)->get() : collect();

        $unpaidInvoices = Invoice::where('user_id', $user->id)->where('status', 'unpaid')->count();

        return view('student.dashboard', compact('user', 'classStudent', 'todaySchedules', 'gradeAvg', 'attendanceSummary', 'activeAssignments', 'unpaidInvoices'));
    }

    public function schedule()
    {
        $user = auth()->user();
        $cs = ClassStudent::where('user_id', $user->id)->whereHas('classroom.academicYear', fn($q) => $q->where('is_active', true))->first();
        $schedules = $cs ?Schedule::where('classroom_id', $cs->classroom_id)->with(['subject', 'teacher'])->orderBy('start_time')->get() : collect();
        return view('student.schedule', compact('schedules'));
    }

    public function grades()
    {
        $grades = Grade::where('user_id', auth()->id())->with('subject')->get();
        return view('student.grades', compact('grades'));
    }

    public function attendance()
    {
        $attendances = Attendance::where('user_id', auth()->id())->with('subject')->orderByDesc('date')->get();
        return view('student.attendance', compact('attendances'));
    }

    public function assignments()
    {
        $user = auth()->user();
        $cs = ClassStudent::where('user_id', $user->id)->whereHas('classroom.academicYear', fn($q) => $q->where('is_active', true))->first();
        $assignments = $cs ?Assignment::where('classroom_id', $cs->classroom_id)->with(['subject', 'submissions'])->orderByDesc('due_date')->get() : collect();
        return view('student.assignments', compact('assignments'));
    }

    public function assignmentSubmit(Request $request, Assignment $assignment)
    {
        $request->validate(['file' => 'required|file|max:10240']);
        $path = $request->file('file')->store('submissions', 'public');
        $assignment->submissions()->create([
            'user_id' => auth()->id(),
            'file_path' => $path,
            'notes' => $request->notes,
        ]);
        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }

    public function materials()
    {
        $user = auth()->user();
        $cs = ClassStudent::where('user_id', $user->id)->whereHas('classroom.academicYear', fn($q) => $q->where('is_active', true))->first();
        $materials = $cs ?Material::where('classroom_id', $cs->classroom_id)->with(['subject', 'teacher'])->latest()->get() : collect();
        return view('student.materials', compact('materials'));
    }

    public function finance()
    {
        $invoices = Invoice::where('user_id', auth()->id())->with('feeType')->get();
        return view('student.finance', compact('invoices'));
    }

    public function paymentUpload(Request $request, Invoice $invoice)
    {
        $request->validate(['amount' => 'required|numeric', 'method' => 'required']);
        $proofPath = $request->hasFile('proof') ? $request->file('proof')->store('payments', 'public') : null;
        $invoice->payments()->create([
            'amount' => $request->amount,
            'payment_method' => $request->method,
            'proof_file' => $proofPath,
            'payment_date' => now(),
            'status' => 'pending',
        ]);
        return back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }

    public function extracurriculars()
    {
        $extracurriculars = Extracurricular::where('is_active', true)->get();
        return view('student.extracurriculars', compact('extracurriculars'));
    }

    public function counseling()
    {
        $records = CounselingRecord::where('student_id', auth()->id())->with('counselor')->latest('date')->get();
        return view('student.counseling', compact('records'));
    }

    public function counselingRequest(Request $request)
    {
        $request->validate(['type' => 'required', 'date' => 'required|date']);
        CounselingRecord::create([
            'student_id' => auth()->id(),
            'type' => $request->type,
            'date' => $request->date,
            'notes' => $request->notes,
            'status' => 'requested',
        ]);
        return back()->with('success', 'Pengajuan konseling berhasil!');
    }
}
