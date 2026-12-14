@extends('layouts.app')
@section('title', 'Priekšmeti — DeGrade')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-3xl font-bold tracking-tight">Priekšmeti</h1>
    <p class="mt-1 text-sm text-ink/70">Priekšmetu saraksts ir kopīgs visām skolām.</p>
</div>

<div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
    <section>
        @forelse ($subjects as $subject)
            @if ($loop->first) <ul class="divide-y divide-ink/10 rounded-lg border border-ink/10 bg-white shadow-sm"> @endif
            <li class="flex items-center justify-between gap-4 px-5 py-3.5">
                <div>
                    <span class="font-medium">{{ $subject->name }}</span>
                    <span class="ml-2 text-sm tabular-nums text-ink/60">{{ $subject->grades_count }} {{ $subject->grades_count === 1 ? 'atzīme' : 'atzīmes' }}</span>
                </div>

                @if ($subject->grades_count === 0)
                    <form method="POST" action="{{ route('subjects.destroy', $subject) }}"
                          onsubmit="return confirm('Dzēst priekšmetu {{ $subject->name }}?')">
                        @csrf @method('DELETE')
                        <button class="rounded-md px-2.5 py-1 text-sm font-medium text-rose-700 transition hover:bg-rose-50">Dzēst</button>
                    </form>
                @endif
            </li>
            @if ($loop->last) </ul> @endif
        @empty
            <div class="rounded-lg border border-dashed border-ink/25 bg-white/60 px-6 py-10 text-center">
                <p class="font-medium">Vēl nav neviena priekšmeta.</p>
                <p class="mt-1 text-sm text-ink/70">Pievieno pirmo priekšmetu, lai varētu likt atzīmes.</p>
            </div>
        @endforelse
    </section>

    <aside>
        <h2 class="mb-3 font-display text-xl font-semibold">Jauns priekšmets</h2>
        <form method="POST" action="{{ route('subjects.store') }}" class="space-y-4 rounded-lg border border-ink/10 bg-white p-5 shadow-sm">
            @csrf
            <x-input name="name" label="Nosaukums" required maxlength="100" placeholder="piem., Ķīmija" />
            <button class="w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">Pievienot priekšmetu</button>
        </form>
    </aside>
</div>
@endsection
