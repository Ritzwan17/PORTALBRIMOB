<?php

namespace App\Http\Controllers\ParentUser;

use App\Http\Controllers\Controller;
use App\Models\{ClassStudent, Grade, Attendance, Schedule, Invoice, CounselingRecord, StudentAchievement, StudentViolation};

class DashboardController extends Controller
{
    private function authorizeChild($childId)
    {
        $child = auth()->user()->children()->findOrFail($childId);
        return $child;
    }

    public function index()
    {
        $parent = auth()->user();
        $children = $parent->children;
        $childrenData = [];

        foreach ($children as $child) {
            $cs = ClassStudent::where('user_id', $child->id)
                ->whereHas('classroom.academicYear', fn($q) => $q->where('is_active', true))
                ->with('classroom.department')->first();

            $grades = Grade::where('user_id', $child->id)->get();
            $attendances = Attendance::where('user_id', $child->id)->get();

            $childrenData[] = [
                'child' => $child,
                'classStudent' => $cs,
                'gradeAvg' => $grades->avg('final_grade') ? number_format($grades->avg('final_grade'), 1) : '-',
                'hadirCount' => $attendances->where('status', 'hadir')->count(),
                'totalAttendance' => $attendances->count(),
                'unpaidInvoices' => Invoice::where('user_id', $child->id)->where('status', 'unpaid')->count(),
            ];
        }

        return view('parent.dashboard', compact('parent', 'childrenData'));
    }

    public function childGrades($childId)
    {
        $child = $this->authorizeChild($childId);
        $grades = Grade::where('user_id', $child->id)->with('subject')->get();
        return view('parent.grades', compact('child', 'grades'));
    }

    public function childAttendance($childId)
    {
        $child = $this->authorizeChild($childId);
        $attendances = Attendance::where('user_id', $child->id)->with('subject')->orderByDesc('date')->get();
        return view('parent.attendance', compact('child', 'attendances'));
    }

    public function childSchedule($childId)
    {
        $child = $this->authorizeChild($childId);
        $cs = ClassStudent::where('user_id', $child->id)->whereHas('classroom.academicYear', fn($q) => $q->where('is_active', true))->first();
        $schedules = $cs ?Schedule::where('classroom_id', $cs->classroom_id)->with(['subject', 'teacher'])->orderBy('start_time')->get() : collect();
        return view('parent.schedule', compact('child', 'schedules'));
    }

    public function childFinance($childId)
    {
        $child = $this->authorizeChild($childId);
        $invoices = Invoice::where('user_id', $child->id)->with('feeType')->get();
        return view('parent.finance', compact('child', 'invoices'));
    }

    public function childCounseling($childId)
    {
        $child = $this->authorizeChild($childId);
        $records = CounselingRecord::where('student_id', $child->id)->with('counselor')->latest('date')->get();
        return view('parent.counseling', compact('child', 'records'));
    }

    public function childAchievements($childId)
    {
        $child = $this->authorizeChild($childId);
        $achievements = StudentAchievement::where('user_id', $child->id)->latest('date')->get();
        $violations = StudentViolation::where('user_id', $child->id)->latest('date')->get();
        return view('parent.achievements', compact('child', 'achievements', 'violations'));
    }
}
