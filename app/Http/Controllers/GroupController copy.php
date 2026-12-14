<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGroupRequest;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /** Skolotāja sākumlapa: skolas grupas un kopsavilkums. */
    public function index(Request $request)
    {
        $teacher  = $request->user()->teacher->load('school');
        $schoolId = (int) $teacher->school_id;

        $groups = Group::where('school_id', $schoolId)
            ->withCount('students')
            ->orderBy('name')
            ->get();

        $stats = [
            'groups'   => $groups->count(),
            'students' => Student::where('school_id', $schoolId)->count(),
            'grades'   => Grade::whereHas('student', fn ($q) => $q->where('school_id', $schoolId))->count(),
        ];

        return view('groups.index', compact('teacher', 'groups', 'stats'));
    }

    public function store(StoreGroupRequest $request)
    {
        Group::create([
            'name'      => $request->validated('name'),
            'school_id' => $request->user()->teacher->school_id,
        ]);

        return back()->with('status', 'Grupa izveidota.');
    }

    /** Grupas žurnāls: skolēni un atzīmes izvēlētajā priekšmetā. */
    public function show(Request $request, Group $group)
    {
        abort_unless((int) $group->school_id === (int) $request->user()->teacher->school_id, 403);

        $group->load('school');
        $subjects = Subject::orderBy('name')->get();
        $subject  = $subjects->firstWhere('id', (int) $request->query('subject')) ?? $subjects->first();

        $students = $group->students()
            ->with([
                'user',
                'grades' => fn ($q) => $subject
                    ? $q->where('subject_id', $subject->id)->orderBy('created_at')
                    : $q->whereRaw('1 = 0'),
            ])
            ->get()
            ->sortBy(fn ($s) => mb_strtolower($s->user->last_name . ' ' . $s->user->first_name))
            ->values();

        return view('groups.show', compact('group', 'subjects', 'subject', 'students'));
    }

    public function destroy(Request $request, Group $group)
    {
        abort_unless((int) $group->school_id === (int) $request->user()->teacher->school_id, 403);

        // students.group_id ir cascadeOnDelete, tāpēc grupu ar skolēniem nedzēšam.
        if ($group->students()->exists()) {
            return back()->withErrors(['group' => 'Grupu nevar dzēst, kamēr tajā ir skolēni.']);
        }

        $group->delete();

        return redirect()->route('groups.index')->with('status', 'Grupa izdzēsta.');
    }
}
