<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-white">Asignaturas</h1>
        <p class="mt-1 text-sm text-slate-400">Agrupa tarjetas y sesiones para mantener el conocimiento ordenado.</p>
    </div>

    <form wire:submit="add" class="flex flex-col gap-3 rounded-2xl border border-slate-800 bg-slate-900/60 p-5 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="subj-name" class="text-xs font-medium text-slate-400">Nombre</label>
            <input id="subj-name" wire:model="name" type="text" maxlength="120" placeholder="Ej. Neurociencia cognitiva"
                class="mt-1 w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
            @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="min-h-11 rounded-xl bg-teal-600 px-6 text-sm font-semibold text-white hover:bg-teal-500 sm:shrink-0">
            Añadir
        </button>
    </form>

    <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5 sm:p-6">
        @if ($subjects->isEmpty())
            <p class="text-sm text-slate-500">Crea tu primera asignatura para etiquetar tarjetas y sesiones.</p>
        @else
            <ul class="divide-y divide-slate-800">
                @foreach ($subjects as $s)
                    <li class="flex flex-col gap-2 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-medium text-slate-100">{{ $s->name }}</p>
                            <p class="text-xs text-slate-500">{{ $s->flashcards_count }} tarjetas · {{ $s->study_sessions_count }} sesiones</p>
                        </div>
                        <button type="button" wire:click="delete({{ $s->id }})" wire:confirm="¿Eliminar asignatura? Las tarjetas quedarán sin asignatura."
                            class="self-start rounded-lg border border-red-900/50 px-3 py-2 text-xs text-red-300 hover:bg-red-950/40 sm:self-center">
                            Eliminar
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
