<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGradeRequest;
use App\Http\Requests\UpdateGradeRequest;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function store(StoreGradeRequest $request)
    {
        $teacher = $request->user()->teacher;
        $student = Student::findOrFail($request->validated('student_id'));

        abort_unless((int) $student->school_id === (int) $teacher->school_id, 403);

        Grade::create([
            'student_id' => $student->id,
            'subject_id' => $request->validated('subject_id'),
            'grade'      => $request->validated('grade'),
            'teacher_id' => $teacher->id,
        ]);

        return back()->with('status', 'Atzīme saglabāta.');
    }

    public function edit(Request $request, Grade $grade)
    {
        $this->authorizeSchool($request, $grade);

        $grade->load(['student.user', 'student.group', 'subject', 'teacher.user']);

        return view('grades.edit', compact('grade'));
    }

    public function update(UpdateGradeRequest $request, Grade $grade)
    {
        $this->authorizeSchool($request, $grade);

        $grade->update(['grade' => $request->validated('grade')]);

        return redirect()->route('students.show', $grade->student_id)->with('status', 'Atzīme atjaunināta.');
    }

    public function destroy(Request $request, Grade $grade)
    {
        $this->authorizeSchool($request, $grade);

        $studentId = $grade->student_id;
        $grade->delete();

        return redirect()->route('students.show', $studentId)->with('status', 'Atzīme dzēsta.');
    }

    private function authorizeSchool(Request $request, Grade $grade): void
    {
        $grade->loadMissing('student');

        abort_unless(
            (int) $grade->student->school_id === (int) $request->user()->teacher->school_id,
            403
        );
    }
}
