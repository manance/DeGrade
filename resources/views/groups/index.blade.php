@extends('layouts.app')
@section('title', 'Grupas — DeGrade')

@section('content')
<div class="mb-8">
    <h1 class="font-display text-3xl font-bold tracking-tight">{{ $teacher->school->name }}</h1>
    <p class="mt-1 text-sm text-ink/70">Izvēlies grupu, lai atvērtu tās žurnālu.</p>
</div>

<dl class="mb-8 grid grid-cols-3 divide-x divide-ink/10 rounded-lg border border-ink/10 bg-white shadow-sm">
    @foreach ([['Grupas', $stats['groups']], ['Skolēni', $stats['students']], ['Izliktās atzīmes', $stats['grades']]] as [$label, $number])
        <div class="px-4 py-4 sm:px-6">
            <dt class="text-sm text-ink/70">{{ $label }}</dt>
            <dd class="font-display text-2xl font-bold tabular-nums sm:text-3xl">{{ $number }}</dd>
        </div>
    @endforeach
</dl>

<div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
    <section>
        <h2 class="mb-3 font-display text-xl font-semibold">Grupas</h2>

        @forelse ($groups as $group)
            @if ($loop->first) <ul class="divide-y divide-ink/10 rounded-lg border border-ink/10 bg-white shadow-sm"> @endif
            <li>
                <a href="{{ route('groups.show', $group) }}" class="flex items-center justify-between gap-4 px-5 py-4 transition hover:bg-brand-50">
                    <span class="font-medium">{{ $group->name }}</span>
                    <span class="text-sm tabular-nums text-ink/70">
                        {{ $group->students_count }} {{ $group->students_count === 1 ? 'skolēns' : 'skolēni' }}
                    </span>
                </a>
            </li>
            @if ($loop->last) </ul> @endif
        @empty
            <div class="rounded-lg border border-dashed border-ink/25 bg-white/60 px-6 py-10 text-center">
                <p class="font-medium">Šajā skolā vēl nav grupu.</p>
                <p class="mt-1 text-sm text-ink/70">Izveido pirmo grupu labajā pusē, lai skolēni varētu reģistrēties.</p>
            </div>
        @endforelse
    </section>

    <aside>
        <h2 class="mb-3 font-display text-xl font-semibold">Jauna grupa</h2>
        <form method="POST" action="{{ route('groups.store') }}" class="space-y-4 rounded-lg border border-ink/10 bg-white p-5 shadow-sm">
            @csrf
            <x-input name="name" label="Grupas nosaukums" required maxlength="50" placeholder="piem., 11.a" />
            <button class="w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">Izveidot grupu</button>
        </form>
    </aside>
</div>
@endsection
