<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DeGrade')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-ink antialiased">

@php
    $user = auth()->user();
    $link = fn (bool $active) => 'rounded-md px-3 py-1.5 text-sm font-medium transition ' .
        ($active ? 'bg-brand-600 text-white' : 'text-ink/70 hover:bg-brand-50 hover:text-brand-700');
@endphp

<header class="sticky top-0 z-20 border-b border-ink/10 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
        <div class="flex items-center gap-6">
            <a href="/" class="font-display text-xl font-bold tracking-tight text-brand-700">DeGrade</a>

            @auth
                <nav class="flex items-center gap-1">
                    @if ($user->is_student)
                        <a href="{{ route('my-grades') }}" class="{{ $link(request()->routeIs('my-grades')) }}">Manas atzīmes</a>
                    @else
                        <a href="{{ route('groups.index') }}" class="{{ $link(request()->routeIs('groups.*') || request()->routeIs('students.*') || request()->routeIs('grades.*')) }}">Grupas</a>
                        <a href="{{ route('subjects.index') }}" class="{{ $link(request()->routeIs('subjects.*')) }}">Priekšmeti</a>
                    @endif
                </nav>
            @endauth
        </div>

        <div class="flex items-center gap-3">
            @auth
                <span class="hidden text-sm text-ink/70 sm:inline">
                    {{ $user->first_name }} {{ $user->last_name }}
                    <span class="ml-1 rounded bg-brand-50 px-1.5 py-0.5 text-xs font-medium text-brand-700">
                        {{ $user->is_student ? 'Skolēns' : 'Skolotājs' }}
                    </span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-md border border-ink/20 px-3 py-1.5 text-sm font-medium transition hover:bg-ink hover:text-white">Iziet</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="{{ $link(request()->routeIs('login')) }}">Ieiet</a>
                <a href="{{ route('register') }}" class="{{ $link(request()->routeIs('register')) }}">Reģistrēties</a>
            @endauth
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl px-4 py-8">
    @if (session('status'))
        <div role="status" class="mb-6 flex items-center gap-2 rounded-md border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any() && ! request()->routeIs('login', 'register'))
        <div role="alert" class="mb-6 rounded-md border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

@stack('scripts')
</body>
</html>
