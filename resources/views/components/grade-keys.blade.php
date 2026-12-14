{{-- Ātrā atzīmju ievade: viens klikšķis = viena atzīme. --}}
@props(['studentId', 'subjectId' => null, 'subjects' => null])

<form method="POST" action="{{ route('grades.store') }}" class="flex flex-wrap items-center gap-1.5">
    @csrf
    <input type="hidden" name="student_id" value="{{ $studentId }}">

    @if ($subjects)
        <select name="subject_id" required aria-label="Priekšmets"
                class="rounded-md border border-ink/20 bg-white py-1.5 pl-2.5 pr-8 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/25">
            @foreach ($subjects as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
            @endforeach
        </select>
    @else
        <input type="hidden" name="subject_id" value="{{ $subjectId }}">
    @endif

    <div class="flex flex-wrap gap-1">
        @foreach (\App\Models\Grade::values() as $value)
            @php
                $tone = match (true) {
                    $value === 'n'  => 'border-dashed border-slate-400 text-slate-600 hover:bg-slate-100',
                    (int) $value >= 8 => 'border-emerald-300 text-emerald-800 hover:bg-emerald-100',
                    (int) $value >= 5 => 'border-amber-300 text-amber-800 hover:bg-amber-100',
                    default         => 'border-rose-300 text-rose-700 hover:bg-rose-100',
                };
            @endphp
            <button type="submit" name="grade" value="{{ $value }}"
                    title="{{ $value === 'n' ? 'Atzīmēt kavējumu' : 'Likt atzīmi ' . $value }}"
                    class="h-8 min-w-8 rounded border bg-white px-1.5 text-sm font-semibold tabular-nums transition active:translate-y-px {{ $tone }}">
                {{ $value }}
            </button>
        @endforeach
    </div>
</form>
