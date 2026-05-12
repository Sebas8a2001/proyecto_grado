<div class="space-y-10">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white sm:text-3xl">Hola, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-slate-400">Aquí ves cómo evoluciona tu uso de la herramienta: tiempo de enfoque y constancia.</p>
        </div>
        <a href="{{ route('pomodoro') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-teal-600 px-4 text-sm font-semibold text-white hover:bg-teal-500 sm:shrink-0">
            Iniciar Pomodoro
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Minutos de enfoque (total)</p>
            <p class="mt-2 text-3xl font-bold text-teal-400">{{ $totalFocusMinutes }}</p>
            <p class="mt-1 text-xs text-slate-500">Suma de sesiones Pomodoro registradas</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Sesiones completadas</p>
            <p class="mt-2 text-3xl font-bold text-slate-100">{{ $totalSessions }}</p>
            <p class="mt-1 text-xs text-slate-500">Cada bloque de trabajo cuenta como una</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Esta semana</p>
            <p class="mt-2 text-3xl font-bold text-emerald-400">{{ $minutesThisWeek }} <span class="text-lg font-semibold text-slate-500">min</span></p>
            @php
                $delta = $minutesThisWeek - $minutesPrevWeek;
            @endphp
            <p class="mt-1 text-xs text-slate-500">
                Semana anterior: {{ $minutesPrevWeek }} min
                @if ($minutesPrevWeek > 0 || $minutesThisWeek > 0)
                    <span class="block pt-1 @if ($delta >= 0) text-emerald-400 @else text-amber-400 @endif">
                        @if ($delta > 0) +{{ $delta }} min vs la semana pasada
                        @elseif ($delta < 0) {{ $delta }} min vs la semana pasada
                        @else Igual que la semana pasada
                        @endif
                    </span>
                @endif
            </p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Racha (días con sesión)</p>
            <p class="mt-2 text-3xl font-bold text-amber-400">{{ $streakDays }}</p>
            <p class="mt-1 text-xs text-slate-500">Días de estudio consecutivos hasta tu última sesión (sin huecos en el calendario).</p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Sesiones (7 días)</p>
            <p class="mt-2 text-2xl font-bold text-teal-400">{{ $stats['sessions_week'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Tarjetas pendientes</p>
            <p class="mt-2 text-2xl font-bold text-amber-400">{{ $stats['cards_due'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Asignaturas</p>
            <p class="mt-2 text-2xl font-bold text-slate-200">{{ $stats['subjects'] }}</p>
        </div>
    </div>

    <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5 sm:p-6">
        <h2 class="text-sm font-semibold text-white">Últimos 14 días · minutos de enfoque por día</h2>
        <p class="mt-1 text-xs text-slate-500">Altura de cada barra = minutos ese día (escala relativa al máximo del periodo).</p>
        <div class="mt-6 flex h-40 items-end justify-between gap-1 sm:gap-2" role="img" aria-label="Gráfico de minutos por día">
            @foreach ($dailyLast14 as $row)
                @php
                    $h = $row['minutes'] > 0 ? max(6, (int) round($row['minutes'] / $maxDaily * 120)) : 4;
                @endphp
                <div class="flex min-w-0 flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-[10px] tabular-nums text-slate-500 sm:text-xs">{{ $row['minutes'] > 0 ? $row['minutes'] : '' }}</span>
                    <div
                        class="w-full max-w-[1.75rem] rounded-t bg-gradient-to-t from-teal-700 to-teal-400 sm:max-w-[2.25rem]"
                        style="height: {{ $h }}px"
                        title="{{ $row['date'] }}: {{ $row['minutes'] }} min, {{ $row['sessions'] }} sesiones"
                    ></div>
                    <span class="w-full truncate text-center text-[9px] text-slate-500 sm:text-[10px]" title="{{ $row['date'] }}">{{ $row['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5 sm:p-6">
        <h2 class="text-sm font-semibold text-white">Últimas 8 semanas · minutos por semana</h2>
        <p class="mt-1 text-xs text-slate-500">Cada barra suma todos los Pomodoros de esa semana (lunes a domingo).</p>
        <div class="mt-6 flex h-44 items-end justify-between gap-2 sm:gap-3" role="img" aria-label="Gráfico de minutos por semana">
            @foreach ($weeklyLast8 as $row)
                @php
                    $h = $row['minutes'] > 0 ? max(8, (int) round($row['minutes'] / $maxWeekly * 130)) : 5;
                @endphp
                <div class="flex min-w-0 flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-[10px] tabular-nums text-slate-500">{{ $row['minutes'] > 0 ? $row['minutes'] : '' }}</span>
                    <div
                        class="w-full rounded-t bg-gradient-to-t from-slate-700 to-teal-500/80"
                        style="height: {{ $h }}px"
                        title="{{ $row['label'] }}: {{ $row['minutes'] }} min"
                    ></div>
                    <span class="hidden text-center text-[9px] text-slate-500 sm:block sm:text-[10px]" title="{{ $row['week_start'] }}">Sem. {{ \Carbon\Carbon::parse($row['week_start'])->weekOfYear }}</span>
                </div>
            @endforeach
        </div>
        <p class="mt-3 text-center text-[10px] text-slate-600 sm:hidden">En móvil, mantén pulsada una barra para ver minutos y semana.</p>
    </section>

    <div class="hidden gap-2 sm:flex sm:flex-wrap">
        <a href="{{ route('pomodoro') }}" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-200 hover:border-teal-500 hover:text-teal-300">Pomodoro</a>
        <a href="{{ route('flashcards') }}" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-200 hover:border-teal-500 hover:text-teal-300">Tarjetas</a>
        <a href="{{ route('subjects') }}" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-200 hover:border-teal-500 hover:text-teal-300">Asignaturas</a>
    </div>

    <section class="rounded-2xl border border-slate-800 bg-slate-900/40 p-5 sm:p-6">
        <h2 class="text-sm font-semibold text-white">Últimas sesiones</h2>
        @if ($recent->isEmpty())
            <p class="mt-4 text-sm text-slate-500">Aún no hay sesiones registradas. Completa un Pomodoro (desde 1 minuto) para ver tu historial.</p>
        @else
            <ul class="mt-4 divide-y divide-slate-800">
                @foreach ($recent as $row)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                        <span class="font-medium text-slate-200">{{ $row->goal_title ?: 'Sesión de enfoque' }}</span>
                        <span class="text-slate-500">{{ $row->subject?->name ?: '—' }}</span>
                        <span class="text-xs text-slate-500">{{ $row->ended_at?->diffForHumans() }}</span>
                        <span class="rounded-full bg-slate-800 px-2 py-0.5 text-xs text-teal-300">{{ $row->completed_minutes }} min</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
