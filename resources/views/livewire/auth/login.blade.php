<div class="mx-auto w-full max-w-md space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Entrar</h1>
        <p class="mt-1 text-sm text-slate-400">Accede a tu panel de estudio.</p>
    </div>

    <form wire:submit="login" class="space-y-4 rounded-2xl border border-slate-800 bg-slate-900/70 p-6 shadow-lg">
        <div>
            <label for="email" class="block text-xs font-medium text-slate-300">Correo</label>
            <input wire:model="email" id="email" type="email" autocomplete="email" required
                class="mt-1 block w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white placeholder-slate-500 focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
            @error('email') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block text-xs font-medium text-slate-300">Contraseña</label>
            <input wire:model="password" id="password" type="password" autocomplete="current-password" required
                class="mt-1 block w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
            @error('password') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-xs text-slate-400">
            <input wire:model="remember" type="checkbox" class="rounded border-slate-600 bg-slate-950 text-teal-500 focus:ring-teal-500">
            Recordarme en este dispositivo
        </label>
        <button type="submit" class="flex w-full min-h-11 items-center justify-center rounded-xl bg-teal-600 text-sm font-semibold text-white hover:bg-teal-500">
            Entrar
        </button>
    </form>

    <p class="text-center text-sm text-slate-400">
        ¿Sin cuenta?
        <a href="{{ route('register') }}" class="font-medium text-teal-400 hover:text-teal-300">Regístrate</a>
    </p>
</div>
