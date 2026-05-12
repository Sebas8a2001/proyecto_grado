<div class="space-y-10">
    <div class="flex justify-center sm:justify-start">
        <x-app-brand variant="hero" />
    </div>

    <section class="rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-900 to-slate-950 p-6 shadow-xl sm:p-10">
        <p class="text-xs font-semibold uppercase tracking-wider text-teal-400">ODS 4 · Educación de calidad</p>
        <h1 class="mt-3 text-2xl font-bold leading-tight text-white sm:text-4xl">
            Aprende con intención frente al ruido digital
        </h1>
        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
            Herramienta para estudiantes universitarios: sesiones de concentración tipo Pomodoro, repaso activo con tarjetas
            y organización por asignatura, alineada con principios cognitivos y estudio estructurado.
        </p>
        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
            <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-teal-500 px-5 text-sm font-semibold text-slate-950 shadow-lg shadow-teal-900/40 hover:bg-teal-400">
                Crear cuenta gratuita
            </a>
            <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-600 px-5 text-sm font-medium text-slate-200 hover:border-teal-500 hover:text-teal-300">
                Ya tengo cuenta
            </a>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-3">
        <article class="rounded-xl border border-slate-800 bg-slate-900/60 p-5">
            <h2 class="text-sm font-semibold text-white">Concentración</h2>
            <p class="mt-2 text-xs leading-relaxed text-slate-400 sm:text-sm">
                Temporizador Pomodoro con registro de sesión para reducir multitarea y fragmentación.
            </p>
        </article>
        <article class="rounded-xl border border-slate-800 bg-slate-900/60 p-5">
            <h2 class="text-sm font-semibold text-white">Retención</h2>
            <p class="mt-2 text-xs leading-relaxed text-slate-400 sm:text-sm">
                Tarjetas con intervalos de repaso que refuerzan la memoria a largo plazo.
            </p>
        </article>
        <article class="rounded-xl border border-slate-800 bg-slate-900/60 p-5">
            <h2 class="text-sm font-semibold text-white">Multidispositivo</h2>
            <p class="mt-2 text-xs leading-relaxed text-slate-400 sm:text-sm">
                Interfaz responsive pensada para móvil, tablet y escritorio.
            </p>
        </article>
    </section>
</div>
