<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /** Skolēna paša atzīmes. */
    public function me(Request $request)
    {
        return $this->render($request->user()->student, false);
    }

    /** Skolotājs skata skolēna atzīmes savā skolā. */
    public function show(Request $request, Student $student)
    {
        abort_unless((int) $student->school_id === (int) $request->user()->teacher->school_id, 403);

        return $this->render($student, true);
    }

    private function render(Student $student, bool $isTeacher)
    {
        $student->load(['user', 'group', 'school', 'grades.subject']);

        $rows = $student->grades
            ->sortBy('created_at')
            ->groupBy('subject_id')
            ->map(fn ($grades) => [
                'subject'  => $grades->first()->subject,
                'grades'   => $grades,
                'average'  => Grade::average($grades),
                'absences' => Grade::absences($grades),
            ])
            ->sortBy(fn ($row) => mb_strtolower($row['subject']->name))
            ->values();

        $overall = [
            'average'  => Grade::average($student->grades),
            'count'    => $student->grades->reject->isAbsence()->count(),
            'absences' => Grade::absences($student->grades),
        ];

        $subjects = $isTeacher ? Subject::orderBy('name')->get() : collect();

        return view('students.show', compact('student', 'rows', 'overall', 'subjects', 'isTeacher'));
    }
}
