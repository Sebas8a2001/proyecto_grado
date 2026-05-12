<div class="mx-auto max-w-lg space-y-6">
    @if ($toast)
        <div class="fixed bottom-24 left-1/2 z-[60] w-[min(100%,22rem)] -translate-x-1/2 rounded-xl border px-4 py-3 text-center text-sm shadow-xl sm:bottom-8 {{ str_starts_with($toast, 'No se guardó') ? 'border-amber-600/60 bg-slate-900/95 text-amber-100' : 'border-teal-600/60 bg-slate-900/95 text-teal-100' }}" role="status">
            <p>{{ $toast }}</p>
            <button type="button" wire:click="dismissToast" class="mt-2 text-xs text-slate-400 underline hover:text-white">Cerrar</button>
        </div>
    @endif

    <div>
        <h1 class="text-2xl font-bold text-white">Pomodoro</h1>
        <p class="mt-1 text-sm text-slate-400">Temporizador local con Alpine. Al terminar el trabajo se guarda la sesión en el servidor.</p>
    </div>

    <div class="space-y-4 rounded-2xl border border-slate-800 bg-slate-900/70 p-5 sm:p-6">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="text-xs font-medium text-slate-400">Trabajo (min)</label>
                <input type="number" wire:model.live="work_minutes" min="1" max="120"
                    class="mt-1 w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-400">Descanso (min)</label>
                <input type="number" wire:model.live="rest_minutes" min="1" max="45"
                    class="mt-1 w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
            </div>
        </div>
        <div>
            <label class="text-xs font-medium text-slate-400">Asignatura (opcional)</label>
            <select wire:model.live="subject_id"
                class="mt-1 w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
                <option value="">— Sin asignatura —</option>
                @foreach ($subjects as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
            @error('subject_id') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="text-xs font-medium text-slate-400">Objetivo del bloque</label>
            <input type="text" wire:model.live="goal_title" maxlength="200"
                class="mt-1 w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
        </div>
    </div>

    <div wire:key="pomodoro-face-{{ $work_seconds }}-{{ $break_seconds }}"
        wire:ignore
        class="rounded-2xl border border-slate-800 bg-gradient-to-b from-slate-900 to-slate-950 p-8 text-center shadow-inner"
        x-data="{
            workTotal: {{ $work_seconds }},
            breakTotal: {{ $break_seconds }},
            phase: 'idle',
            left: {{ $work_seconds }},
            timer: null,
            fmt(s) {
                const m = Math.floor(s / 60).toString().padStart(2, '0');
                const sec = (s % 60).toString().padStart(2, '0');
                return m + ':' + sec;
            },
            syncFromWire() {
                const wm = Math.max(1, Number($wire.work_minutes) || 25);
                const bm = Math.max(1, Number($wire.rest_minutes) || 5);
                this.workTotal = wm * 60;
                this.breakTotal = bm * 60;
                if (this.phase === 'idle') this.left = this.workTotal;
            },
            startWork() {
                this.syncFromWire();
                if (this.timer) clearInterval(this.timer);
                this.phase = 'work';
                this.left = this.workTotal;
                this.timer = setInterval(() => {
                    if (this.left <= 0) {
                        clearInterval(this.timer);
                        this.timer = null;
                        $wire.recordPomodoro(this.workTotal);
                        this.phase = 'break';
                        this.left = this.breakTotal;
                        this.timer = setInterval(() => {
                            if (this.left <= 0) {
                                clearInterval(this.timer);
                                this.timer = null;
                                this.phase = 'idle';
                                this.syncFromWire();
                            } else this.left--;
                        }, 1000);
                    } else this.left--;
                }, 1000);
            },
            pause() {
                if (this.timer) clearInterval(this.timer);
                this.timer = null;
            },
            reset() {
                this.pause();
                this.phase = 'idle';
                this.syncFromWire();
            }
        }">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-500" x-text="phase === 'work' ? 'Enfoque' : (phase === 'break' ? 'Descanso' : 'Listo')"></p>
        <p class="mt-4 font-mono text-5xl font-bold tabular-nums text-white sm:text-6xl" x-text="fmt(left)"></p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <button type="button" class="min-h-11 min-w-[7rem] rounded-xl bg-teal-600 px-4 text-sm font-semibold text-white hover:bg-teal-500 disabled:opacity-40"
                x-bind:disabled="phase === 'work' || phase === 'break'"
                @click="startWork()">
                Empezar
            </button>
            <button type="button" class="min-h-11 min-w-[7rem] rounded-xl border border-slate-600 px-4 text-sm font-medium text-slate-200 hover:border-teal-500"
                @click="pause()">Pausa</button>
            <button type="button" class="min-h-11 min-w-[7rem] rounded-xl border border-slate-700 px-4 text-sm text-slate-400 hover:text-white"
                @click="reset()">Reiniciar</button>
        </div>
    </div>

    <p class="text-center text-xs text-slate-500">
        Consejo: silencia notificaciones y deja el teléfono boca abajo durante el bloque de enfoque.
    </p>
</div>
