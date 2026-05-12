<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-white">Tarjetas de repaso</h1>
        <p class="mt-1 text-sm text-slate-400">Activa la recuperación activa: pregunta en el anverso, respuesta al voltear.</p>
    </div>

    <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5 sm:p-6">
        @if ($active)
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                <span>Tarjeta pendiente</span>
                @if ($active->subject)
                    <span class="rounded-full bg-slate-800 px-2 py-0.5 text-teal-300">{{ $active->subject->name }}</span>
                @endif
                <span>Caja Leitner: {{ $active->box }}</span>
            </div>
            <button type="button" wire:click="flip" class="mt-4 w-full min-h-[10rem] rounded-2xl border border-slate-700 bg-slate-950/80 p-6 text-left text-slate-100 shadow-inner transition hover:border-teal-600 sm:min-h-[12rem]"
                @if ($show_back) disabled @endif>
                @if ($show_back)
                    <span class="text-xs font-semibold uppercase tracking-wide text-teal-400">Respuesta</span>
                    <p class="mt-2 whitespace-pre-wrap text-sm leading-relaxed">{{ $active->back }}</p>
                @else
                    <span class="text-xs font-semibold uppercase tracking-wide text-amber-400">Pregunta</span>
                    <p class="mt-2 whitespace-pre-wrap text-sm leading-relaxed">{{ $active->front }}</p>
                    <p class="mt-4 text-xs text-slate-500">Pulsa para voltear (o usa el botón inferior).</p>
                @endif
            </button>
            @if (! $show_back)
                <div class="mt-4 flex justify-center">
                    <button type="button" wire:click="flip" class="min-h-11 rounded-xl border border-slate-600 px-4 text-sm text-slate-200 hover:border-teal-500">Voltear</button>
                </div>
            @else
                <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <button type="button" wire:click="rateHard" class="min-h-11 rounded-xl border border-amber-700/60 bg-amber-950/40 text-sm font-semibold text-amber-200 hover:bg-amber-950/70">
                        Difícil · repetir pronto
                    </button>
                    <button type="button" wire:click="rateGood" class="min-h-11 rounded-xl bg-teal-600 text-sm font-semibold text-white hover:bg-teal-500">
                        Bien · intervalo mayor
                    </button>
                </div>
            @endif
        @else
            <p class="text-sm text-slate-400">No hay tarjetas pendientes ahora. Crea una nueva o vuelve más tarde.</p>
        @endif
    </section>

    <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5 sm:p-6">
        <h2 class="text-sm font-semibold text-white">Nueva tarjeta</h2>
        <form wire:submit="addCard" class="mt-4 space-y-4">
            <div>
                <label class="text-xs text-slate-400">Anverso (pregunta)</label>
                <textarea wire:model="new_front" rows="2" class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"></textarea>
                @error('new_front') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs text-slate-400">Reverso (respuesta)</label>
                <textarea wire:model="new_back" rows="3" class="mt-1 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"></textarea>
                @error('new_back') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs text-slate-400">Asignatura (opcional)</label>
                <select wire:model="new_subject_id" class="mt-1 w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white">
                    <option value="">— Sin asignatura —</option>
                    @foreach ($subjects as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
                @error('new_subject_id') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full min-h-11 rounded-xl bg-teal-600 text-sm font-semibold text-white hover:bg-teal-500 sm:w-auto sm:px-6">
                Guardar tarjeta
            </button>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-800 bg-slate-900/30 p-5 sm:p-6">
        <h2 class="text-sm font-semibold text-white">Recientes</h2>
        @if ($all->isEmpty())
            <p class="mt-3 text-sm text-slate-500">Aún no hay tarjetas.</p>
        @else
            <ul class="mt-4 divide-y divide-slate-800">
                @foreach ($all as $c)
                    <li class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-slate-200">{{ $c->front }}</p>
                            <p class="text-xs text-slate-500">
                                Próximo: {{ $c->next_review_at ? $c->next_review_at->diffForHumans() : 'nuevo' }}
                                · Caja {{ $c->box }}
                                @if ($c->subject) · {{ $c->subject->name }} @endif
                            </p>
                        </div>
                        <button type="button" wire:click="deleteCard({{ $c->id }})" wire:confirm="¿Eliminar esta tarjeta?"
                            class="shrink-0 rounded-lg border border-red-900/50 px-3 py-2 text-xs text-red-300 hover:bg-red-950/40">
                            Eliminar
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
