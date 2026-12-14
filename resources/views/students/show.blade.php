@extends('layouts.app')
@section('title', $student->user->first_name . ' ' . $student->user->last_name . ' — DeGrade')

@section('content')
@if ($isTeacher)
    <a href="{{ route('groups.show', $student->group_id) }}" class="text-sm text-brand-600 underline underline-offset-2">← {{ $student->group->name }}</a>
@endif

<div class="mt-2 mb-6">
    <h1 class="font-display text-3xl font-bold tracking-tight">
        {{ $isTeacher ? $student->user->first_name . ' ' . $student->user->last_name : 'Manas atzīmes' }}
    </h1>
    <p class="mt-1 text-sm text-ink/70">{{ $student->school->name }} · {{ $student->group->name }}</p>
</div>

<dl class="mb-8 grid grid-cols-3 divide-x divide-ink/10 rounded-lg border border-ink/10 bg-white shadow-sm">
    <div class="px-4 py-4 sm:px-6">
        <dt class="text-sm text-ink/70">Vidējā atzīme</dt>
        <dd class="font-display text-2xl font-bold tabular-nums sm:text-3xl">{{ $overall['average'] !== null ? number_format($overall['average'], 2, ',', '') : '—' }}</dd>
    </div>
    <div class="px-4 py-4 sm:px-6">
        <dt class="text-sm text-ink/70">Atzīmes</dt>
        <dd class="font-display text-2xl font-bold tabular-nums sm:text-3xl">{{ $overall['count'] }}</dd>
    </div>
    <div class="px-4 py-4 sm:px-6">
        <dt class="text-sm text-ink/70">Kavējumi</dt>
        <dd class="font-display text-2xl font-bold tabular-nums sm:text-3xl">{{ $overall['absences'] }}</dd>
    </div>
</dl>

@if ($isTeacher)
    <section class="mb-8 rounded-lg border border-ink/10 bg-white p-5 shadow-sm">
        <h2 class="mb-3 font-display text-lg font-semibold">Likt atzīmi</h2>
        @if ($subjects->isEmpty())
            <p class="text-sm text-ink/70">Vispirms <a href="{{ route('subjects.index') }}" class="font-medium text-brand-600 underline underline-offset-2">pievieno priekšmetu</a>.</p>
        @else
            <x-grade-keys :student-id="$student->id" :subjects="$subjects" />
        @endif
    </section>
@endif

<h2 class="mb-3 font-display text-xl font-semibold">Pa priekšmetiem</h2>

@forelse ($rows as $row)
    @if ($loop->first) <div class="divide-y divide-ink/10 rounded-lg border border-ink/10 bg-white shadow-sm"> @endif
    <div class="grid gap-3 px-5 py-4 sm:grid-cols-[12rem_1fr_auto] sm:items-center">
        <h3 class="font-medium">{{ $row['subject']->name }}</h3>
        <div class="flex flex-wrap gap-1">
            @foreach ($row['grades'] as $grade)
                <x-grade :grade="$grade" :href="$isTeacher ? route('grades.edit', $grade) : null" />
            @endforeach
        </div>
        <div class="flex items-baseline gap-4 text-sm sm:justify-end">
            <span class="text-ink/70">Vidējā <strong class="ml-1 text-base text-ink tabular-nums">{{ $row['average'] !== null ? number_format($row['average'], 2, ',', '') : '—' }}</strong></span>
            @if ($row['absences'])
                <span class="text-ink/70">Kavējumi <strong class="ml-1 text-base text-ink tabular-nums">{{ $row['absences'] }}</strong></span>
            @endif
        </div>
    </div>
    @if ($loop->last) </div> @endif
@empty
    <div class="rounded-lg border border-dashed border-ink/25 bg-white/60 px-6 py-10 text-center">
        <p class="font-medium">{{ $isTeacher ? 'Šim skolēnam vēl nav atzīmju.' : 'Tev vēl nav izliktu atzīmju.' }}</p>
        @unless ($isTeacher)
            <p class="mt-1 text-sm text-ink/70">Kad skolotājs izliks atzīmi, tā parādīsies šeit.</p>
        @endunless
    </div>
@endforelse
@endsection
