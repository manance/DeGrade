@extends('layouts.app')
@section('title', 'Labot atzīmi — DeGrade')

@section('content')
<div class="mx-auto max-w-lg">
    <a href="{{ route('students.show', $grade->student_id) }}" class="text-sm text-brand-600 underline underline-offset-2">← Atpakaļ pie skolēna</a>

    <h1 class="mt-2 font-display text-3xl font-bold tracking-tight">Labot atzīmi</h1>
    <p class="mt-1 text-sm text-ink/70">
        {{ $grade->student->user->first_name }} {{ $grade->student->user->last_name }} · {{ $grade->student->group->name }} · {{ $grade->subject->name }}
    </p>
    <p class="mt-0.5 text-sm text-ink/70">
        Izlika {{ $grade->created_at->format('d.m.Y H:i') }}, skolotājs {{ $grade->teacher->user->first_name }} {{ $grade->teacher->user->last_name }}.
    </p>

    <form method="POST" action="{{ route('grades.update', $grade) }}" class="mt-6 rounded-lg border border-ink/10 bg-white p-6 shadow-sm">
        @csrf @method('PUT')

        <fieldset>
            <legend class="mb-3 text-sm font-medium">Jaunā atzīme</legend>
            <div class="flex flex-wrap gap-2">
                @foreach (\App\Models\Grade::values() as $value)
                    <label class="cursor-pointer">
                        <input type="radio" name="grade" value="{{ $value }}" class="peer sr-only" @checked(old('grade', $grade->grade) === $value)>
                        <span class="flex h-11 min-w-11 items-center justify-center rounded-md border border-ink/20 px-2 text-base font-semibold tabular-nums transition hover:border-brand-500 peer-checked:border-brand-600 peer-checked:bg-brand-600 peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-500">{{ $value }}</span>
                    </label>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-ink/60">"n" ir kavējums.</p>
            @error('grade') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </fieldset>

        <button class="mt-5 w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">Saglabāt izmaiņas</button>
    </form>

    <form method="POST" action="{{ route('grades.destroy', $grade) }}" class="mt-3"
          onsubmit="return confirm('Dzēst šo atzīmi?')">
        @csrf @method('DELETE')
        <button class="w-full rounded-md border border-rose-300 px-4 py-2.5 text-sm font-medium text-rose-700 transition hover:bg-rose-50">Dzēst atzīmi</button>
    </form>
</div>
@endsection
