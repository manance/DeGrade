@extends('layouts.app')
@section('title', $group->name . ' — DeGrade')

@section('content')
<a href="{{ route('groups.index') }}" class="text-sm text-brand-600 underline underline-offset-2">Visas grupas</a>

<div class="mt-2 mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-display text-3xl font-bold tracking-tight">{{ $group->name }}</h1>
        <p class="mt-1 text-sm text-ink/70">{{ $group->school->name }} · {{ $students->count() }} {{ $students->count() === 1 ? 'skolēns' : 'skolēni' }}</p>
    </div>

    @if ($students->isEmpty())
        <form method="POST" action="{{ route('groups.destroy', $group) }}"
              onsubmit="return confirm('Dzēst grupu {{ $group->name }}?')">
            @csrf @method('DELETE')
            <button class="rounded-md border border-rose-300 px-3 py-1.5 text-sm font-medium text-rose-700 transition hover:bg-rose-50">Dzēst grupu</button>
        </form>
    @endif
</div>

@if ($subjects->isEmpty())
    <div class="rounded-lg border border-dashed border-ink/25 bg-white/60 px-6 py-10 text-center">
        <p class="font-medium">Vēl nav neviena priekšmeta.</p>
        <a href="{{ route('subjects.index') }}" class="mt-2 inline-block text-sm font-medium text-brand-600 underline underline-offset-2">Pievienot priekšmetu</a>
    </div>
@else
    {{-- Priekšmeta izvēle --}}
    <nav class="mb-4 flex flex-wrap gap-1.5" aria-label="Priekšmeti">
        @foreach ($subjects as $item)
            <a href="{{ route('groups.show', ['group' => $group, 'subject' => $item->id]) }}"
               @if ($item->id === $subject->id) aria-current="page" @endif
               class="rounded-full border px-3.5 py-1.5 text-sm font-medium transition {{ $item->id === $subject->id ? 'border-brand-600 bg-brand-600 text-white' : 'border-ink/20 bg-white hover:border-brand-500 hover:text-brand-700' }}">
                {{ $item->name }}
            </a>
        @endforeach
    </nav>

    @if ($students->isEmpty())
        <div class="rounded-lg border border-dashed border-ink/25 bg-white/60 px-6 py-10 text-center">
            <p class="font-medium">Grupā vēl nav skolēnu.</p>
            <p class="mt-1 text-sm text-ink/70">Skolēni parādīsies šeit, kad reģistrēsies un izvēlēsies šo grupu.</p>
        </div>
    @else
        <div class="overflow-x-auto rounded-lg border border-ink/10 bg-white shadow-sm">
            <table class="w-full min-w-[56rem] text-sm">
                <caption class="sr-only">{{ $group->name }} žurnāls: {{ $subject->name }}</caption>
                <thead class="border-b border-ink/10 bg-brand-50/60 text-left text-ink/70">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium">Skolēns</th>
                        <th scope="col" class="px-4 py-3 font-medium">Atzīmes</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">Vidējā</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">Kavējumi</th>
                        <th scope="col" class="px-4 py-3 font-medium">Likt atzīmi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink/10">
                    @foreach ($students as $student)
                        @php $average = \App\Models\Grade::average($student->grades); @endphp
                        <tr class="align-top">
                            <td class="px-4 py-3">
                                <a href="{{ route('students.show', $student) }}" class="font-medium text-brand-700 underline-offset-2 hover:underline">
                                    {{ $student->user->last_name }} {{ $student->user->first_name }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex max-w-xs flex-wrap gap-1">
                                    @forelse ($student->grades as $grade)
                                        <x-grade :grade="$grade" :href="route('grades.edit', $grade)" />
                                    @empty
                                        <span class="text-ink/40">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold tabular-nums">{{ $average !== null ? number_format($average, 2, ',', '') : '—' }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ \App\Models\Grade::absences($student->grades) }}</td>
                            <td class="px-4 py-3">
                                <x-grade-keys :student-id="$student->id" :subject-id="$subject->id" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-sm text-ink/60">Spied uz atzīmes, lai to labotu vai dzēstu. "n" ir kavējums, tas netiek ieskaitīts vidējā.</p>
    @endif
@endif
@endsection
