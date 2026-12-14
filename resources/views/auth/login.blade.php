@extends('layouts.app')
@section('title', 'Ieiet — DeGrade')

@section('content')
<div class="mx-auto mt-8 max-w-md">
    <h1 class="font-display text-3xl font-bold tracking-tight">Ieiet kontā</h1>
    <p class="mt-1 text-sm text-ink/70">Skolēni redz savas atzīmes, skolotāji tās izliek.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4 rounded-lg border border-ink/10 bg-white p-6 shadow-sm">
        @csrf
        <x-input name="email" label="E-pasts" type="email" required autofocus autocomplete="email" />
        <x-input name="password" label="Parole" type="password" required autocomplete="current-password" />

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="size-4 rounded border-ink/30 text-brand-600">
            Atcerēties mani
        </label>

        <button class="w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">Ieiet</button>
    </form>

    <p class="mt-4 text-center text-sm text-ink/70">
        Vēl nav konta? <a href="{{ route('register') }}" class="font-medium text-brand-600 underline underline-offset-2">Reģistrēties</a>
    </p>
</div>
@endsection
