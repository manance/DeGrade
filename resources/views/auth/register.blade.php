@extends('layouts.app')
@section('title', 'Reģistrācija — DeGrade')

@section('content')
<div class="mx-auto mt-4 max-w-lg">
    <h1 class="font-display text-3xl font-bold tracking-tight">Izveidot kontu</h1>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5 rounded-lg border border-ink/10 bg-white p-6 shadow-sm">
        @csrf

        <fieldset>
            <legend class="mb-2 text-sm font-medium">Es esmu</legend>
            <div class="grid grid-cols-2 gap-2">
                @foreach ([1 => 'Skolēns', 0 => 'Skolotājs'] as $value => $label)
                    <label class="cursor-pointer">
                        <input type="radio" name="is_student" value="{{ $value }}" class="peer sr-only"
                               @checked((string) old('is_student', 1) === (string) $value)>
                        <span class="block rounded-md border border-ink/20 px-4 py-2.5 text-center text-sm font-medium transition peer-checked:border-brand-600 peer-checked:bg-brand-600 peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-500">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('is_student') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </fieldset>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="first_name" label="Vārds" required maxlength="50" autocomplete="given-name" />
            <x-input name="last_name" label="Uzvārds" required maxlength="50" autocomplete="family-name" />
        </div>

        <x-input name="email" label="E-pasts" type="email" required autocomplete="email" />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="password" label="Parole" type="password" required autocomplete="new-password" />
            <x-input name="password_confirmation" label="Parole vēlreiz" type="password" required autocomplete="new-password" />
        </div>
        <p class="-mt-3 text-xs text-ink/60">Vismaz 6 rakstzīmes, ar burtiem un cipariem.</p>

        <div>
            <label for="school_id" class="mb-1.5 block text-sm font-medium">Skola</label>
            <select id="school_id" name="school_id" required
                    class="w-full rounded-md border border-ink/20 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/25">
                <option value="">Izvēlies skolu</option>
                @foreach ($schools as $school)
                    <option value="{{ $school->id }}" @selected((string) old('school_id') === (string) $school->id)>{{ $school->name }}</option>
                @endforeach
            </select>
            @error('school_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div id="group-field">
            <label for="group_id" class="mb-1.5 block text-sm font-medium">Grupa</label>
            <select id="group_id" name="group_id"
                    class="w-full rounded-md border border-ink/20 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/25">
                <option value="">Izvēlies grupu</option>
                @foreach ($groups as $group)
                    <option value="{{ $group->id }}" data-school="{{ $group->school_id }}"
                            @selected((string) old('group_id') === (string) $group->id)>{{ $group->name }}</option>
                @endforeach
            </select>
            <p id="group-hint" class="mt-1 hidden text-sm text-ink/60">Vispirms izvēlies skolu.</p>
            @error('group_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <button class="w-full rounded-md bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">Reģistrēties</button>
    </form>

    <p class="mt-4 text-center text-sm text-ink/70">
        Jau ir konts? <a href="{{ route('login') }}" class="font-medium text-brand-600 underline underline-offset-2">Ieiet</a>
    </p>
</div>
@endsection

@push('scripts')
<script>
    const school = document.getElementById('school_id');
    const group = document.getElementById('group_id');
    const groupField = document.getElementById('group-field');
    const hint = document.getElementById('group-hint');
    const roles = document.querySelectorAll('input[name="is_student"]');

    function sync() {
        const isStudent = document.querySelector('input[name="is_student"]:checked')?.value === '1';

        // Skolotājam grupa nav vajadzīga; atslēgts lauks netiek sūtīts.
        groupField.classList.toggle('hidden', !isStudent);
        group.disabled = !isStudent;
        group.required = isStudent;

        let visible = 0;
        for (const option of group.options) {
            if (!option.value) continue;
            const match = option.dataset.school === school.value;
            option.hidden = !match;
            option.disabled = !match;
            if (match) visible++;
        }
        if (group.selectedOptions[0]?.disabled) group.value = '';

        hint.textContent = !school.value
            ? 'Vispirms izvēlies skolu.'
            : (visible === 0 ? 'Šajā skolā vēl nav grupu. Lūdz skolotājam tādu izveidot.' : '');
        hint.classList.toggle('hidden', !hint.textContent);
    }

    school.addEventListener('change', () => { group.value = ''; sync(); });
    roles.forEach(r => r.addEventListener('change', sync));
    sync();
</script>
@endpush
