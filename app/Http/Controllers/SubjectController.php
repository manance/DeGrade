<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubjectRequest;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::withCount('grades')->orderBy('name')->get();

        return view('subjects.index', compact('subjects'));
    }

    public function store(StoreSubjectRequest $request)
    {
        Subject::create($request->validated());

        return back()->with('status', 'Priekšmets pievienots.');
    }

    public function destroy(Subject $subject)
    {
        // grades.subject_id nav cascade, tāpēc priekšmetu ar atzīmēm nedzēšam.
        if ($subject->grades()->exists()) {
            return back()->withErrors(['subject' => 'Priekšmetu nevar dzēst, jo tam jau ir izliktas atzīmes.']);
        }

        $subject->delete();

        return back()->with('status', 'Priekšmets izdzēsts.');
    }
}
